<?php

namespace App\Http\Controllers;

use App\Models\RawDataImport;
use App\Models\XmlContract;
use Illuminate\Http\Request;

class XmlController extends Controller
{
    public function prepare(Request $request)
    {
        $month = $request->input('month');
        $year = $request->input('year');

        $raws = RawDataImport::where('import_month', $month)
            ->where('import_year', $year)
            ->get();

        if ($raws->isEmpty()) {
            return back()->with('error', 'Aucune donnée trouvée pour cette période.');
        }


        $raws->chunk(100)->each(function ($imports) {
            foreach ($imports as $import) {
                // Éviter les doublons
                if (!\App\Models\XmlContract::where('ContractCode', $import->ContractCode)
                    ->where('import_month', $import->import_month)
                    ->where('import_year', $import->import_year)
                    ->exists()) {

                    $data = $import->toArray();

                    // 1. Consented = Yes
                    $data['Consented'] = 'Yes';

                    // 2. Téléphones (RETAIL & CORPORATE)
                    $defaultPhone = '+22921312424';
                    $phones = [$data['MobilePhone'] ?? '', $data['FixedLine'] ?? '', $data['PhoneNumber'] ?? ''];
                    $validPhone = null;
                    foreach ($phones as $p) {
                        $p = preg_replace('/[^\d+]/', '', $p); // Nettoyage
                        if (preg_match('/^\+22901\d{8}$/', $p)) {
                            $validPhone = preg_replace('/^\+22901(\d{8})$/', '+229$1', $p);
                            break;
                        } elseif (preg_match('/^\+229\d{8}$/', $p)) {
                            $validPhone = $p;
                            break;
                        }
                    }
                    if (!$validPhone) {
                        $validPhone = $defaultPhone;
                    }
                    $data['MobilePhone'] = $data['FixedLine'] = $data['PhoneNumber'] = $validPhone;

                    // 3. RETAIL : identifiants prioritaires
                    if (strtoupper($data['ClientType'] ?? '') === 'RETAIL') {
                        $hasNationalID = !empty($data['NationalID']);
                        $hasPassport = !empty($data['PassportNumber']);
                        $hasIDDoc = !empty($data['IDDocumentNumber']);
                        // Si aucun identifiant, fallback
                        if (!$hasNationalID && !$hasPassport && !$hasIDDoc) {
                            $data['NationalID'] = $data['ContractCode'];
                            $data['NationalIDIssueDate'] = $data['StartDate'];
                            $data['NationalIDExpirationDate'] = $data['ExpectedEndDate'];
                        }
                        // Priorité : NationalID > Passport > IDDocument
                        if ($hasNationalID) {
                            $data['PassportNumber'] = $data['PassportIssueDate'] = $data['PassportExpirationDate'] = null;
                            $data['IDDocumentNumber'] = $data['IDDocumentIssueDate'] = $data['IDDocumentExpirationDate'] = null;
                        } elseif ($hasPassport) {
                            $data['NationalID'] = $data['NationalIDIssueDate'] = $data['NationalIDExpirationDate'] = null;
                            $data['IDDocumentNumber'] = $data['IDDocumentIssueDate'] = $data['IDDocumentExpirationDate'] = null;
                        } elseif ($hasIDDoc) {
                            $data['NationalID'] = $data['NationalIDIssueDate'] = $data['NationalIDExpirationDate'] = null;
                            $data['PassportNumber'] = $data['PassportIssueDate'] = $data['PassportExpirationDate'] = null;
                        }
                    }

                    // 4. CORPORATE : valeurs par défaut
                    if (strtoupper($data['ClientType'] ?? '') === 'CORPORATE') {
                        $data['LegalForm'] = 'Other';
                        if (empty($data['RegistrationNumber']) || !preg_match('/^[A-Za-z0-9]{5,}$/', $data['RegistrationNumber'])) {
                            $data['RegistrationNumber'] = 'RCCM';
                        }
                        if (empty($data['TaxNumber']) || !preg_match('/^\d{13}$/', $data['TaxNumber'])) {
                            $data['TaxNumber'] = $data['CifId'] ?? '';
                        }
                    }

                    \App\Models\XmlContract::create($data);
                }
            }
        });

    return back()->with('success', 'Les données ont été traitées et transférées dans la table xml_contracts. Elles sont prêtes pour la génération du fichier XML.');
    }
}

