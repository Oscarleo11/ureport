@extends('layouts.dashboard')

@section('content')
<div class="section-header">
    <h1 class="h3 mb-4 font-weight-bold">Modifier la ligne</h1>
</div>

<form action="{{ route('import.update', $record->id) }}" method="POST">
    @csrf
    <div class="card">
        <div class="card-body">
            @foreach ($columns as $col)
                <div class="form-group">
                    <label for="{{ $col }}">{{ $col }}</label>
                    <input type="text" class="form-control" id="{{ $col }}" name="{{ $col }}" value="{{ old($col, $record->$col) }}">
                </div>
            @endforeach
            <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
            <a href="{{ route('import.show', ['filename' => $record->source_filename, 'month' => $record->import_month, 'year' => $record->import_year]) }}" class="btn btn-secondary">Annuler</a>
        </div>
    </div>
</form>
@endsection
