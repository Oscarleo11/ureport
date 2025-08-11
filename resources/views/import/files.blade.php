@extends('layouts.dashboard')

@section('content')
    <div class="section-header">
        <h1 class="h3 mb-4 font-weight-bold">Fichiers importés</h1>
    </div>
    <!-- Alerte de succès -->
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle mr-2"></i>
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif


    <!-- Tableau principal -->
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0 text-primary font-weight-bold">
                        <i class="fas fa-list mr-2"></i>
                        Liste des fichiers importés
                    </h5>
                </div>

                <div class="card-body p-0">
                    @if ($imports->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="font-weight-bold text-dark border-0">
                                            {{-- <i class="fas fa-calendar-alt mr-1 text-primary"></i> --}}
                                            Mois
                                        </th>
                                        <th class="font-weight-bold text-dark border-0">
                                            {{-- <i class="fas fa-calendar mr-1 text-primary"></i> --}}
                                            Année
                                        </th>
                                        <th class="font-weight-bold text-dark border-0">
                                            {{-- <i class="fas fa-file mr-1 text-primary"></i> --}}
                                            Nom du fichier
                                        </th>
                                        <th class="font-weight-bold text-dark border-0">
                                            {{-- <i class="fas fa-clock mr-1 text-primary"></i> --}}
                                            Date d'import
                                        </th>
                                        <th class="font-weight-bold text-dark border-0 text-center">
                                            {{-- <i class="fas fa-cogs mr-1 text-primary"></i> --}}
                                            Actions
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($imports as $import)
                                        <tr class="border-bottom">
                                            <td class="align-middle py-3">
                                                <span class="badge badge-secondary px-3 py-2">
                                                    {{ $import->import_month }}
                                                </span>
                                            </td>
                                            <td class="align-middle py-3">
                                                <span class="font-weight-bold text-dark">
                                                    {{ $import->import_year }}
                                                </span>
                                            </td>
                                            <td class="align-middle py-3">
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-file-csv text-success mr-2"></i>
                                                    <span class="text-dark">{{ $import->source_filename }}</span>
                                                </div>
                                            </td>
                                            <td class="align-middle py-3">
                                                <div>
                                                    <div class="font-weight-bold text-dark">
                                                        {{ $import->created_at->format('d/m/Y') }}
                                                    </div>
                                                    <small class="text-muted">
                                                        {{ $import->created_at->format('H:i') }}
                                                    </small>
                                                </div>
                                            </td>
                                            <td class="align-middle py-3 text-center">
                                                <div class="btn-group" role="group">
                                                    <!-- Bouton Voir -->
                                                    <a href="{{ route('import.show', [
                                                        'filename' => $import->source_filename,
                                                        'month' => $import->import_month,
                                                        'year' => $import->import_year,
                                                    ]) }}"
                                                        class="btn btn-info btn-sm mr-1">
                                                        <i class="fas fa-eye mr-1"></i>
                                                        Voir
                                                    </a>
                                                    <!-- Bouton Supprimer -->
                                                    <form
                                                        action="{{ route('import.destroy', [
                                                            'filename' => $import->source_filename,
                                                            'month' => $import->import_month,
                                                            'year' => $import->import_year,
                                                        ]) }}"
                                                        method="POST"
                                                        onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce fichier importé ? Cette action est irréversible.');"
                                                        class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button class="btn btn-primary btn-sm" type="submit">
                                                            <i class="fas fa-trash mr-1"></i>
                                                            Supprimer
                                                        </button>
                                                    </form>
                                                    <!-- Bouton Transférer vers XML Contracts (par mois/année) -->
                                                    <form action="{{ route('xml.prepare') }}" method="POST" class="d-inline ml-1">
                                                        @csrf
                                                        <input type="hidden" name="month" value="{{ $import->import_month }}">
                                                        <input type="hidden" name="year" value="{{ $import->import_year }}">
                                                        <button type="submit" class="btn btn-warning btn-sm" title="Transférer ce mois/année vers XML Contracts">
                                                            <i class="fas fa-random mr-1"></i>Transférer XML
                                                        </button>
                                                    </form>
                                                    <!-- Bouton Exporter XML (par mois/année) -->
                                                    <a href="{{ route('xml.export', ['month' => $import->import_month, 'year' => $import->import_year]) }}" class="btn btn-success btn-sm ml-1" title="Exporter le XML de ce mois/année">
                                                        <i class="fas fa-file-export mr-1"></i>Exporter XML
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                            {{-- <!-- Actions globales (optionnelles) -->
                            <div class="mt-3">
                                <form action="{{ route('xml.prepare') }}" method="POST" class="d-inline-block mr-2"
                                    onsubmit="return confirm('Transférer toutes les données affichées vers xml_contracts ?');">
                                    @csrf
                                    <button type="submit" class="btn btn-warning">
                                        <i class="fas fa-random mr-1"></i>Transférer tout vers XML Contracts
                                    </button>
                                </form>
                                <a href="{{ route('xml.export') }}" class="btn btn-success">
                                    <i class="fas fa-file-export mr-1"></i>Exporter tout le XML (tous les mois/années)
                                </a>
                            </div> --}}

                        </div>
                    @else
                        <!-- État vide -->
                        <div class="text-center py-5">
                            <div class="mb-4">
                                <i class="fas fa-file-import fa-4x text-muted"></i>
                            </div>
                            <h5 class="text-muted mb-3">Aucun fichier importé trouvé</h5>
                            <p class="text-muted">
                                Il n'y a actuellement aucun fichier importé dans le système.
                            </p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
