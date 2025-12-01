@extends('layouts.app')

@section('title', 'Megyék listája')

@section('content')
    <div class="container">
        <h1>Megyék</h1>

        @if($isAuthenticated)
            <div class="toolbar">
                <a href="/counties/create" class="btn">
                    <i class="fa fa-plus"></i> Új
                </a>
            </div>
        @endif
        {{-- Kereső form --}}
        @include('layouts.search-form', ['action' => route('counties.index')])

        {{-- Flash üzenetek --}}
        @include('layouts.flash')

        {{-- Megyék táblázata --}}
        <table class="table table-bordered">
            <thead>
            <tr>
                <th>#</th>
                <th>Név</th>
                <th>Műveletek</th>
            </tr>
            </thead>
            <tbody>
            @forelse($entities as $county)
                <tr>
                    <td>{{ $county->id }}</td>
                    <td>{{ $county->name }}</td>
                    <td>
                        <div class="action-buttons">
                            <a href="{{ route('counties.show', $county->id) }}" class="btn btn-info" title="Megtekintés">
                                🔍 Megtekintés
                            </a>
                            @if($isAuthenticated)
                                <a href="{{ route('counties.edit', $county->id) }}" class="btn btn-primary" title="Szerkesztés">
                                    ✏️ Szerkesztés
                                </a>

                                {{-- Törlés form --}}
                                <form action="{{ route('counties.destroy', $county->id) }}" method="POST" class="inline-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" onclick="return confirm('Biztosan törölni szeretnéd ezt a megyét?')" title="Törlés">
                                        🗑️ Törlés
                                    </button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">Nincs megye a rendszerben.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <style>
        .action-buttons {
            display: flex;
            gap: 10px;
            align-items: center;
            flex-wrap: wrap;
        }

        .inline-form {
            display: inline-block;
            margin: 0;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 10px 16px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s;
            white-space: nowrap;
        }

        .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        }

        .btn-info {
            background-color: #17a2b8;
            color: white;
        }

        .btn-info:hover {
            background-color: #138496;
            color: white;
        }

        .btn-primary {
            background-color: #007bff;
            color: white;
        }

        .btn-primary:hover {
            background-color: #0056b3;
            color: white;
        }

        .btn-danger {
            background-color: #dc3545;
            color: white;
        }

        .btn-danger:hover {
            background-color: #c82333;
            color: white;
        }
    </style>
@endsection