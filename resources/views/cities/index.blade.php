@extends('layouts.app')

@section('title', 'Városok listája')

@section('content')
    <div class="container">
        <h1>Városok</h1>

        @if($isAuthenticated)
            <div class="toolbar">
                <a href="/cities/create" class="btn">
                    <i class="fa fa-plus"></i> Új város
                </a>
            </div>
        @endif

        {{-- Flash üzenetek --}}
        @include('layouts.flash')

        {{-- County Selection --}}
        <div class="filter-section">
            <form method="get" action="{{ route('cities.index') }}" id="countyForm">
                <div class="mb-3">
                    <label for="county_id" class="form-label">Válassz megyét:</label>
                    <select name="county_id" id="county_id" class="form-control" onchange="this.form.submit()">
                        <option value="">-- Válassz megyét --</option>
                        @foreach($counties as $county)
                            <option value="{{ $county->id }}" {{ $selectedCountyId == $county->id ? 'selected' : '' }}>
                                {{ $county->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </form>
        </div>

        {{-- Initial Letters Filter --}}
        @if($selectedCountyId && count($letters) > 0)
            <div class="letters-filter">
                <h3>Kezdőbetű:</h3>
                <div class="letters-container">
                    @foreach($letters as $letter)
                        <a href="{{ route('cities.index', ['county_id' => $selectedCountyId, 'letter' => $letter]) }}" 
                           class="letter-btn {{ $selectedLetter == $letter ? 'active' : '' }}">
                            {{ strtoupper($letter) }}
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Cities Table --}}
        @if(count($cities) > 0)
            <table class="table table-bordered">
                <thead>
                <tr>
                    <th>#</th>
                    <th>Város neve</th>
                    <th>Irányítószám</th>
                    <th>Műveletek</th>
                </tr>
                </thead>
                <tbody>
                @foreach($cities as $city)
                    <tr>
                        <td>{{ $city->id }}</td>
                        <td>{{ $city->name }}</td>
                        <td>{{ $city->postal_code }}</td>
                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('cities.show', $city->id) }}" class="btn btn-info" title="Megtekintés">
                                    🔍 Megtekintés
                                </a>
                                @if($isAuthenticated)
                                    <a href="{{ route('cities.edit', $city->id) }}" class="btn btn-primary" title="Szerkesztés">
                                        ✏️ Szerkesztés
                                    </a>

                                    {{-- Törlés form --}}
                                    <form action="{{ route('cities.destroy', $city->id) }}" method="POST" class="inline-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger" 
                                                onclick="return confirm('Biztosan törölni szeretnéd ezt a várost?')" title="Törlés">
                                            🗑️ Törlés
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @elseif($selectedCountyId && $selectedLetter)
            <p>Nincs találat a kiválasztott szűrési feltételekkel.</p>
        @endif
    </div>

    <style>
        .filter-section {
            margin: 20px 0;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 5px;
        }

        .letters-filter {
            margin: 20px 0;
            padding: 15px;
            background: #fff;
            border: 1px solid #dee2e6;
            border-radius: 5px;
        }

        .letters-filter h3 {
            margin-bottom: 15px;
            font-size: 18px;
        }

        .letters-container {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .letter-btn {
            display: inline-block;
            padding: 8px 16px;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            font-weight: bold;
            transition: background 0.3s;
        }

        .letter-btn:hover {
            background: #0056b3;
            color: white;
        }

        .letter-btn.active {
            background: #28a745;
        }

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

        .toolbar {
            margin: 15px 0;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 10px 16px;
            border-radius: 6px;
            text-decoration: none;
            border: none;
            cursor: pointer;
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
