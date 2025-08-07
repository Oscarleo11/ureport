<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RawDataImport;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Carbon\Carbon;


// Contrôleur principal pour la gestion des imports de fichiers et la visualisation des données importées
class ImportController extends Controller
{
    /**
     * Page d'accueil de l'import : formulaire d'import + historique des imports.
     * Affiche un seul enregistrement par fichier importé (groupé par mois/année/nom).
     */
    public function index()
    {
        $imports = RawDataImport::select('import_month', 'import_year', 'source_filename', \DB::raw('MIN(created_at) as created_at'))
            ->groupBy('import_month', 'import_year', 'source_filename')
            ->orderByDesc('created_at')
            ->get();
        return view('import.index', compact('imports'));
    }

    /**
     * Traite l'import d'un fichier Excel ou TXT, enregistre chaque ligne dans la table raw_data_imports.
     * Gère le mapping dynamique des colonnes et ignore les lignes vides.
     */
    public function store(Request $request)
    {
        // Validation des champs du formulaire (mois, année, fichier)
        $request->validate([
            'import_month' => 'required|integer|min:1|max:12',
            'import_year' => 'required|integer|min:2000|max:2100',
            'file' => 'required|file|mimes:xls,xlsx,txt',
        ]);

        // Préparation du nom de fichier et stockage dans /storage/app/public/uploads
        $file = $request->file('file');
        $ext = $file->getClientOriginalExtension();
        $filename = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME), '_') . '.' . $ext;
        $path = $file->storeAs('uploads', $filename, 'public');
        $fullPath = storage_path("app/public/uploads/{$filename}");
        // Vérification que le fichier a bien été uploadé
        if (!file_exists($fullPath)) {
            dd("❌ Fichier introuvable : {$fullPath}");
        }

        $rows = [];
        // Lecture du fichier selon son extension (Excel ou TXT)

        if (in_array($ext, ['xls', 'xlsx'])) {
            // Lecture d'un fichier Excel
            $spreadsheet = IOFactory::load($fullPath);
            $data = $spreadsheet->getActiveSheet()->toArray(null, true, false, false);

            if (empty($data)) {
                dd("❌ Le fichier est vide ou mal formaté.");
            }

            $headers = array_shift($data); // Première ligne = en-têtes
            \Log::info('En-têtes détectés :', $headers); // Log pour debug

            // On associe chaque ligne à ses en-têtes
            foreach ($data as $row) {
                $rowAssoc = array_combine($headers, $row);
                if ($rowAssoc !== false) {
                    $rows[] = $rowAssoc;
                }
            }

        } elseif ($ext === 'txt') {
            // Lecture d'un fichier TXT (tabulé)
            $fileContents = file($fullPath);
            $headers = str_getcsv(array_shift($fileContents), "\t");
            foreach ($fileContents as $line) {
                $row = str_getcsv($line, "\t");
                $rows[] = array_combine($headers, $row);
            }
        }

        // 🧪 Debug : première ligne
        // Si aucune donnée à insérer, on arrête tout
        if (empty($rows)) {
            dd("❌ Aucune donnée à insérer. Vérifie le contenu du fichier.");
        }

        \Log::info('Première ligne de données :', $rows[0]);

        // Préparation des données pour une insertion par lot (batch insert)
        $filename = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME), '_') . '.' . $ext;
        $tableColumns = Schema::getColumnListing('raw_data_imports');
        $dateFields = [
            'DateOfLastPayment',
            'StartDate',
            'ExpectedEndDate',
            'RealEndDate',
            'DelinquencyDate',
            'DateOfBirth',
            'NationalIDIssueDate',
            'NationalIDExpirationDate',
            'PassportIssueDate',
            'PassportExpirationDate',
            'ResidencePermitIssueDate',
            'ResidencePermitExpirationDate',
            'DrivingLicenseIssueDate',
            'DrivingLicenseExpirationDate',
            'ConsularCardIssueDate',
            'ConsularCardExpirationDate',
            'IDDocumentIssueDate',
            'IDDocumentExpirationDate',
            'ValuationDate',
            'EstablishmentDate',
            // champs date
        ];
        foreach ($rows as $row) {
            // Ignore les lignes vides (toutes les valeurs vides)
            if (empty(array_filter($row))) {
                continue;
            }
            $record = [
                'import_month' => $request->import_month,
                'import_year' => $request->import_year,
                'source_filename' => $filename,
                'created_at' => now(),
                'updated_at' => now(),
            ];
            foreach ($row as $key => $value) {
                $column = preg_replace('/[^a-zA-Z0-9_]/', '', $key); // Nettoyage du nom de colonne

                if (in_array($column, $tableColumns)) {
                    // Si le champ est un champ date (exactement dans la liste)
                    if (in_array($column, $dateFields)) {
                        if (empty($value) || trim($value) === '' || $value === '?') {
                            $record[$column] = null;
                        } else {
                            try {
                                $parsed = \Carbon\Carbon::parse($value);
                                $record[$column] = $parsed->format('Y-m-d');
                                \Log::info("Date insérée pour {$column} : {$record[$column]}");
                            } catch (\Exception $e) {
                                \Log::warning("⚠️ Date invalide ignorée pour la colonne {$column} : {$value}");
                                $record[$column] = null;
                            }
                        }
                    } else {
                        // Correction ici pour gérer le zéro
                        $record[$column] = ($value === '' || $value === '?') ? null : $value;
                        if ($value === '0' || $value === 0) {
                            $record[$column] = 0;
                        }
                    }
                } else {
                    \Log::warning("⚠️ Colonne non trouvée dans la table : {$column}");
                }
            }
            $batch[] = $record;
        }
        // Insertion par lot (plus rapide et moins gourmand en mémoire)
        if (!empty($batch)) {
            $chunkSize = 50; // Limite pour éviter l'erreur MySQL
            foreach ($batch as $record) {
                RawDataImport::create($record);
            }

        }

        // Redirection avec message de succès
        return redirect()->route('import.index')->with('success', 'Importation réussie !');
    }


    /**
     * Affiche les données d'un fichier importé (toutes les lignes associées à un import).
     * Utilisé pour la visualisation détaillée depuis la liste des fichiers importés.
     */
    public function show(Request $request)
    {
        $filename = $request->query('filename');
        $month = $request->query('month');
        $year = $request->query('year');
        $rows = RawDataImport::where('source_filename', $filename)
            ->where('import_month', $month)
            ->where('import_year', $year)
            ->paginate(50) // ← charge 50 lignes par page
            ->appends([
                'filename' => $filename,
                'month' => $month,
                'year' => $year
            ]);

        if ($rows->isEmpty()) {
            return redirect()->route('import.files')->with('error', 'Aucune donnée trouvée pour ce fichier.');
        }
        // On récupère dynamiquement les colonnes présentes dans la table
        $columns = array_keys($rows->first()->getAttributes());
        // On retire les colonnes techniques
        $columns = array_diff($columns, ['id', 'import_month', 'import_year', 'source_filename', 'created_at', 'updated_at']);
        return view('import.show', compact('rows', 'columns', 'filename', 'month', 'year'));
    }
    /**
     * Affiche la liste des fichiers importés (distincts).
     */
    /**
     * Affiche la liste des fichiers importés (distincts par mois/année/nom).
     * Utilisé pour la page "Fichiers importés".
     */
    public function files()
    {
        $imports = RawDataImport::select('import_month', 'import_year', 'source_filename', \DB::raw('MIN(created_at) as created_at'))
            ->groupBy('import_month', 'import_year', 'source_filename')
            ->orderByDesc('created_at')
            ->get();
        return view('import.files', compact('imports'));
    }

    /**
     * Affiche les données d'un fichier importé.
     */
    // Variante francisée de show() si besoin (non utilisée par défaut)
    public function sh(Request $request)
    {
        $filename = $request->query('filename');
        $month = $request->query('month');
        $year = $request->query('year');
        $rows = RawDataImport::where('source_filename', $filename)
            ->where('import_month', $month)
            ->where('import_year', $year)
            ->get();
        if ($rows->isEmpty()) {
            return redirect()->route('import.files')->with('error', 'Aucune donnée trouvée pour ce fichier.');
        }
        // On récupère dynamiquement les colonnes présentes dans la table
        $columns = array_keys($rows->first()->getAttributes());
        // On retire les colonnes techniques
        $columns = array_diff($columns, ['id', 'import_month', 'import_year', 'source_filename', 'created_at', 'updated_at']);
        return view('import.show', compact('rows', 'columns', 'filename', 'month', 'year'));
    }

    public function destroyBatch(Request $request)
    {
        $request->validate([
            'filename' => 'required|string',
            'import_month' => 'required|integer',
            'import_year' => 'required|integer',
        ]);

        RawDataImport::where('source_filename', $request->filename)
            ->where('import_month', $request->import_month)
            ->where('import_year', $request->import_year)
            ->delete();

        return redirect()->route('import.files')->with('success', 'Import supprimé avec succès.');
    }

    public function destroy(Request $request)
    {
        $filename = $request->query('filename');
        $month = $request->query('month');
        $year = $request->query('year');

        RawDataImport::where('source_filename', $filename)
            ->where('import_month', $month)
            ->where('import_year', $year)
            ->delete();

        return redirect()->route('import.files')->with('success', 'Fichier supprimé avec succès');
    }

    public function edit($id)
    {
        $record = RawDataImport::findOrFail($id);
        $columns = array_keys($record->getAttributes());

        // Retire les colonnes techniques
        $columns = array_diff($columns, ['id', 'created_at', 'updated_at']);

        return view('import.edit', compact('record', 'columns'));
    }

    public function inlineUpdate(Request $request, $id)
    {
        $record = RawDataImport::findOrFail($id);

        $input = $request->except(['_token']);

        foreach ($input as $key => $value) {
            $record->$key = ($value === '' || $value === '?') ? null : $value;
        }

        $record->save();

        return back()->with('success', 'Ligne mise à jour avec succès.');
    }

}