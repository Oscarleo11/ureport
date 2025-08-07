@extends('layouts.dashboard')

@section('content')
    <div class="section-header">
        <h1 class="h3 mb-4 font-weight-bold">Données importées : {{ $filename }}</h1>
        <div class="section-header-breadcrumb text-muted mb-2 pl-6">
            Donnée de : {{ $month }}/{{ $year }} |
            Total : {{ $rows->total() }} lignes
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow mb-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-sm mb-0">
                    <thead class="bg-light">
                        <tr>
                            @foreach ($columns as $col)
                                <th class="align-middle">{{ $col }}</th>
                            @endforeach
                            <th class="align-middle">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($rows as $row)
                            <tr>
                                <form method="POST" action="{{ route('import.inlineUpdate', $row->id) }}">
                                    @csrf
                                    @foreach ($columns as $col)
                                        <td class="p-1">
                                            @php
                                                $inputClass = 'form-control form-control-sm';
                                                $inputName = $col;
                                                $inputValue = old($col, $row->$col);
                                                $inputStyle = '';

                                                // Définition des tailles en fonction du type de champ
                                                if (strpos(strtolower($col), 'date') !== false) {
                                                    $inputStyle = 'min-width: 110px;';
                                                } elseif (
                                                    strpos(strtolower($col), 'amount') !== false ||
                                                    strpos(strtolower($col), 'value') !== false
                                                ) {
                                                    $inputStyle = 'min-width: 120px;';
                                                } elseif (
                                                    strpos(strtolower($col), 'name') !== false ||
                                                    strpos(strtolower($col), 'description') !== false
                                                ) {
                                                    $inputStyle = 'min-width: 150px;';
                                                } else {
                                                    $inputStyle = 'min-width: 100px;';
                                                }
                                            @endphp
                                            <input type="text" class="{{ $inputClass }}" name="{{ $inputName }}"
                                                value="{{ $inputValue }}" style="{{ $inputStyle }}">
                                        </td>
                                    @endforeach
                                    <td class="p-1">
                                        <button type="submit" class="btn btn-success btn-sm px-2">✔</button>
                                    </td>
                                </form>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between align-items-center px-3 py-2">
                <div class="text-muted small">
                    Affichage de {{ $rows->firstItem() }} à {{ $rows->lastItem() }} sur {{ $rows->total() }} éléments
                </div>
                <div>
                    {{ $rows->onEachSide(1)->links('pagination::bootstrap-4') }}
                </div>
            </div>
        </div>
    </div>

    <style>
        .table {
            font-size: 0.85rem;
        }

        .table th {
            white-space: nowrap;
            position: sticky;
            top: 0;
            background: #f8f9fa;
            z-index: 10;
        }

        .table td {
            vertical-align: middle;
            padding: 0.25rem !important;
        }

        .form-control-sm {
            height: calc(1.5em + 0.5rem + 2px);
            padding: 0.25rem 0.5rem;
        }

        .pagination {
            margin: 0;
        }
    </style>
@endsection
