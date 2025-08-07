@extends('layouts.dashboard')

@section('content')
    <div class="section-header">
        <h1 class="h3 mb-4 font-weight-bold">Import de fichier</h1>
    </div>
    <div class="row justify-content-center">
        <div class="col-md-8">

            <!-- Messages d'alerte -->
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle mr-2"></i>
                    {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle mr-2"></i>
                    {{ session('error') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            <!-- Formulaire d'import -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0 text-primary font-weight-bold">
                        <i class="fas fa-file-upload mr-2"></i>
                        Nouveau fichier
                    </h5>
                </div>


                <div class="card-body">

                    <form action="{{ route('import.store') }}" method="POST" enctype="multipart/form-data" id="import-form">
                        @csrf

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="import_month" class="font-weight-bold text-dark">
                                        <i class="fas fa-calendar-alt text-primary mr-1"></i>
                                        Mois
                                    </label>
                                    <select name="import_month" id="import_month" class="form-control" required>
                                        <option value="">Sélectionner un mois</option>
                                        <option value="1" {{ old('import_month') == '1' ? 'selected' : '' }}>Janvier
                                        </option>
                                        <option value="2" {{ old('import_month') == '2' ? 'selected' : '' }}>Février
                                        </option>
                                        <option value="3" {{ old('import_month') == '3' ? 'selected' : '' }}>Mars
                                        </option>
                                        <option value="4" {{ old('import_month') == '4' ? 'selected' : '' }}>Avril
                                        </option>
                                        <option value="5" {{ old('import_month') == '5' ? 'selected' : '' }}>Mai
                                        </option>
                                        <option value="6" {{ old('import_month') == '6' ? 'selected' : '' }}>Juin
                                        </option>
                                        <option value="7" {{ old('import_month') == '7' ? 'selected' : '' }}>Juillet
                                        </option>
                                        <option value="8" {{ old('import_month') == '8' ? 'selected' : '' }}>Août
                                        </option>
                                        <option value="9" {{ old('import_month') == '9' ? 'selected' : '' }}>Septembre
                                        </option>
                                        <option value="10" {{ old('import_month') == '10' ? 'selected' : '' }}>Octobre
                                        </option>
                                        <option value="11" {{ old('import_month') == '11' ? 'selected' : '' }}>Novembre
                                        </option>
                                        <option value="12" {{ old('import_month') == '12' ? 'selected' : '' }}>Décembre
                                        </option>
                                    </select>
                                    @error('import_month')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="import_year" class="font-weight-bold text-dark">
                                        <i class="fas fa-calendar text-primary mr-1"></i>
                                        Année
                                    </label>
                                    <input type="number" name="import_year" id="import_year" class="form-control"
                                        min="2000" max="2100" value="{{ old('import_year', date('Y')) }}"
                                        placeholder="Ex: {{ date('Y') }}" required>
                                    @error('import_year')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="file" class="font-weight-bold text-dark">
                                <i class="fas fa-file text-primary mr-1"></i>
                                Fichier
                            </label>
                            <div class="custom-file">
                                <input type="file" name="file" id="file" class="custom-file-input"
                                    accept=".xls,.xlsx,.txt" required>
                                <label class="custom-file-label" for="file">
                                    Choisir un fichier
                                </label>
                            </div>
                            <small class="form-text text-muted">
                                <i class="fas fa-info-circle mr-1"></i>
                                Formats acceptés : Excel (.xls, .xlsx) et Texte (.txt). Taille maximum : 10MB
                            </small>
                            @error('file')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <a href="{{ route('import.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left mr-2"></i>Retour
                            </a>
                            <button type="submit" class="btn btn-primary btn-lg" id="import-btn">
                                <span id="import-btn-text"><i class="fas fa-upload mr-2"></i>Importer le fichier</span>
                                <span id="import-loading" class="d-none">
                                    <span class="spinner-border spinner-border-sm mr-2" role="status" aria-hidden="true"></span>
                                    Import en cours...
                                </span>
                            </button>
                        </div>

                    </form>
                </div>
            </div>

            <!-- Historique des imports -->
            {{-- <div class="card shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 text-primary font-weight-bold">
                            <i class="fas fa-history mr-2"></i>
                            Historique des imports récents
                        </h5>
                        <span class="badge badge-secondary">{{ $imports->count() }} import(s)</span>
                    </div>
                </div>
                <div class="card-body p-0">
                    @if ($imports->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach ($imports as $import)
                                <div class="list-group-item border-0 py-3">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-file-excel text-success mr-3 fa-lg"></i>
                                            <div>
                                                <div class="font-weight-bold text-dark">
                                                    {{ $import->source_filename }}
                                                </div>
                                                <div class="text-muted small">
                                                    <i class="fas fa-calendar-alt mr-1"></i>
                                                    {{ DateTime::createFromFormat('!m', $import->import_month)->format('F') }}
                                                    {{ $import->import_year }}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            <div class="font-weight-bold text-dark">
                                                {{ $import->created_at->format('d/m/Y') }}
                                            </div>
                                            <div class="text-muted small">
                                                {{ $import->created_at->format('H:i') }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <!-- État vide -->
                        <div class="text-center py-5">
                            <div class="mb-3">
                                <i class="fas fa-history fa-3x text-muted"></i>
                            </div>
                            <h6 class="text-muted">Aucun import trouvé</h6>
                            <p class="text-muted small mb-0">
                                L'historique de vos imports apparaîtra ici
                            </p>
                        </div>
                    @endif
                </div>
            </div> --}}

        </div>
    </div>

    <div id="import-overlay" style="display:none;position:fixed;z-index:9999;top:0;left:0;width:100vw;height:100vh;background:rgba(255,255,255,0.85);align-items:center;justify-content:center;">
        <div class="text-center">
            <div class="spinner-border text-primary" style="width:3rem;height:3rem;" role="status">
                <span class="sr-only">Chargement...</span>
            </div>
            <div class="mt-3 font-weight-bold text-primary">Import en cours...</div>
        </div>
    </div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('import-form');
    const btn = document.getElementById('import-btn');
    const btnText = document.getElementById('import-btn-text');
    const loading = document.getElementById('import-loading');
    const overlay = document.getElementById('import-overlay');
    if (form) {
        form.addEventListener('submit', function () {
            btn.disabled = true;
            if(btnText) btnText.classList.add('d-none');
            if(loading) loading.classList.remove('d-none');
            if (overlay) {
                overlay.style.display = 'flex';
            }
        });
    }
});
</script>
@endpush
