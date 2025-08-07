@extends('layouts.dashboard')

@section('content')
<div class="section-header">
    <h1 class="h3 mb-4 font-weight-bold">Tableau de bord</h1>
</div>
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm mb-4">
            <div class="card-body text-center">
                <h5 class="mb-3">Bienvenue sur UReporting !</h5>
                <a href="{{ route('import.index') }}" class="btn btn-primary">
                    <i class="fas fa-file-import mr-1"></i> Importer un fichier
                </a>
            </div>
        </div>
    </div>
</div>
@endsection