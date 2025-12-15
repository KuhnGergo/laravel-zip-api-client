@extends('layouts.app')

@section('title', 'Városok listája')

@section('content')
    <div class="container">
        @include('layouts.toolbar', [
            'routes' => [
                'csv' => route('cities.export.csv', ['county_id' => $selectedCountyId, 'letter' => $selectedLetter]),
                'pdf' => route('cities.export.pdf', ['county_id' => $selectedCountyId, 'letter' => $selectedLetter]),
                'mail' => route('mail.cities', ['county_id' => $selectedCountyId, 'letter' => $selectedLetter]),
            ],
        ])

        <h1>Városok</h1>

        @if($isAuthenticated)
            <div class="toolbar">
                <button onclick="createCityModal()" class="btn btn-success">
                    ➕ Új város
                </button>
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
                                <button onclick="showCityModal({{ $city->id }}, '{{ addslashes($city->name) }}', '{{ $city->postal_code }}', '{{ addslashes(collect($counties)->firstWhere('id', $city->county_id)?->name ?? '') }}', {{ $city->county_id ?? 'null' }})" class="btn btn-info" title="Megtekintés">
                                    🔍 Megtekintés
                                </button>
                                @if($isAuthenticated)
                                    <button onclick="editCityModal({{ $city->id }}, '{{ addslashes($city->name) }}', '{{ $city->postal_code }}', {{ $city->county_id ?? 'null' }})" class="btn btn-primary" title="Szerkesztés">
                                        ✏️ Szerkesztés
                                    </button>

                                    <button onclick="deleteCityModal({{ $city->id }}, '{{ addslashes($city->name) }}')" class="btn btn-danger" title="Törlés">
                                        🗑️ Törlés
                                    </button>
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

    {{-- Show Modal --}}
    <div id="showModal" class="modal" style="display: none;">
        <div class="modal-content">
            <span class="close" onclick="closeModal('showModal')">&times;</span>
            <h2 id="showModalTitle"></h2>
            <div class="modal-body">
                <div class="detail-row">
                    <strong>Azonosító:</strong>
                    <span id="showModalId"></span>
                </div>
                <div class="detail-row">
                    <strong>Város neve:</strong>
                    <span id="showModalName"></span>
                </div>
                <div class="detail-row">
                    <strong>Irányítószám:</strong>
                    <span id="showModalPostalCode"></span>
                </div>
                <div class="detail-row">
                    <strong>Megye:</strong>
                    <span id="showModalCounty"></span>
                </div>
            </div>
        </div>
    </div>

    {{-- Edit Modal --}}
    <div id="editModal" class="modal" style="display: none;">
        <div class="modal-content">
            <span class="close" onclick="closeModal('editModal')">&times;</span>
            <h2>Város szerkesztése</h2>
            <form id="editForm" method="POST">
                @csrf
                @method('PUT')
                <input type="hidden" name="letter" value="{{ $selectedLetter }}">
                <div class="form-group">
                    <label for="editName">Város neve:</label>
                    <input type="text" id="editName" name="name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="editPostalCode">Irányítószám:</label>
                    <input type="text" id="editPostalCode" name="zip_code" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="editCounty">Megye:</label>
                    <select id="editCounty" name="county_id" class="form-control" required>
                        @foreach($counties as $county)
                            <option value="{{ $county->id }}">{{ $county->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="modal-actions">
                    <button type="submit" class="btn btn-success">💾 Mentés</button>
                    <button type="button" class="btn btn-secondary" onclick="closeModal('editModal')">❌ Mégse</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Create Modal --}}
    <div id="createModal" class="modal" style="display: none;">
        <div class="modal-content">
            <span class="close" onclick="closeModal('createModal')">&times;</span>
            <h2>Új város létrehozása</h2>
            <form action="{{ route('cities.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="createName">Város neve:</label>
                    <input type="text" id="createName" name="name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="createPostalCode">Irányítószám:</label>
                    <input type="text" id="createPostalCode" name="zip_code" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="createCounty">Megye:</label>
                    <select id="createCounty" name="county_id" class="form-control" required>
                        @foreach($counties as $county)
                            <option value="{{ $county->id }}" {{ $selectedCountyId == $county->id ? 'selected' : '' }}>
                                {{ $county->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="modal-actions">
                    <button type="submit" class="btn btn-success">💾 Létrehozás</button>
                    <button type="button" class="btn btn-secondary" onclick="closeModal('createModal')">❌ Mégse</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Delete Confirmation Modal --}}
    <div id="deleteModal" class="modal" style="display: none;">
        <div class="modal-content">
            <span class="close" onclick="closeModal('deleteModal')">&times;</span>
            <h2>⚠️ Megerősítés</h2>
            <div class="modal-body">
                <p>Biztosan törölni szeretnéd a következő várost?</p>
                <p><strong id="deleteCityName"></strong></p>
            </div>
            <form id="deleteForm" method="POST">
                @csrf
                @method('DELETE')
                <input type="hidden" name="county_id" value="{{ $selectedCountyId }}">
                <input type="hidden" name="letter" value="{{ $selectedLetter }}">
                <div class="modal-actions">
                    <button type="submit" class="btn btn-danger">🗑️ Törlés</button>
                    <button type="button" class="btn btn-secondary" onclick="closeModal('deleteModal')">❌ Mégse</button>
                </div>
            </form>
        </div>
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

        .btn-success {
            background-color: #28a745;
            color: white;
        }

        .btn-success:hover {
            background-color: #218838;
            color: white;
        }

        .btn-secondary {
            background-color: #6c757d;
            color: white;
        }

        .btn-secondary:hover {
            background-color: #5a6268;
            color: white;
        }

        /* Modal Styles */
        .modal {
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0, 0, 0, 0.5);
            animation: fadeIn 0.3s;
        }

        .modal-content {
            background-color: #fefefe;
            margin: 5% auto;
            padding: 30px;
            border-radius: 8px;
            width: 90%;
            max-width: 600px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
            animation: slideDown 0.3s;
        }

        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
            line-height: 20px;
        }

        .close:hover,
        .close:focus {
            color: #000;
        }

        .modal h2 {
            margin-top: 0;
            margin-bottom: 20px;
            color: #333;
        }

        .modal-body {
            margin: 20px 0;
        }

        .detail-row {
            display: flex;
            padding: 12px 0;
            border-bottom: 1px solid #f0f0f0;
        }

        .detail-row:last-child {
            border-bottom: none;
        }

        .detail-row strong {
            width: 150px;
            color: #555;
        }

        .detail-row span {
            flex: 1;
            color: #333;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #555;
        }

        .form-control {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
            box-sizing: border-box;
        }

        .form-control:focus {
            outline: none;
            border-color: #007bff;
            box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.1);
        }

        .modal-actions {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
            margin-top: 20px;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideDown {
            from {
                transform: translateY(-50px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
    </style>

    <script>
        function showCityModal(id, name, postalCode, countyName, countyId) {
            document.getElementById('showModalTitle').textContent = name;
            document.getElementById('showModalId').textContent = id;
            document.getElementById('showModalName').textContent = name;
            document.getElementById('showModalPostalCode').textContent = postalCode;
            document.getElementById('showModalCounty').textContent = countyName || 'N/A';
            document.getElementById('showModal').style.display = 'block';
        }

        function editCityModal(id, name, postalCode, countyId) {
            document.getElementById('editName').value = name;
            document.getElementById('editPostalCode').value = postalCode;
            document.getElementById('editCounty').value = countyId || '';
            document.getElementById('editForm').action = '/cities/' + id;
            document.getElementById('editModal').style.display = 'block';
        }

        function createCityModal() {
            document.getElementById('createName').value = '';
            document.getElementById('createPostalCode').value = '';
            document.getElementById('createCounty').value = '{{ $selectedCountyId }}' || '';
            document.getElementById('createModal').style.display = 'block';
        }

        function deleteCityModal(id, name) {
            document.getElementById('deleteCityName').textContent = name;
            document.getElementById('deleteForm').action = '/cities/' + id;
            document.getElementById('deleteModal').style.display = 'block';
        }

        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }

        // Close modal when clicking outside of it
        window.onclick = function(event) {
            if (event.target.classList.contains('modal')) {
                event.target.style.display = 'none';
            }
        }

        // Close modal with Escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeModal('showModal');
                closeModal('editModal');
                closeModal('createModal');
                closeModal('deleteModal');
            }
        });
    </script>
@endsection
