@extends('layouts.app')

@section('title', 'Megyék listája')

@section('content')
    <div class="container">
        @include('layouts.toolbar', [
            'routes' => [
                'csv' => route('counties.export.csv'),
                'pdf' => route('counties.export.pdf'),
                'mail' => route('mail.counties'),
            ],
        ])

        <h1>Megyék</h1>

        @if($isAuthenticated)
            <div class="toolbar">
                <button onclick="createCountyModal()" class="btn btn-success">
                    ➕ Új megye
                </button>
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
                            <button onclick="showCountyModal({{ $county->id }}, '{{ addslashes($county->name) }}')" class="btn btn-info" title="Megtekintés">
                                🔍 Megtekintés
                            </button>
                            @if($isAuthenticated)
                                <button onclick="editCountyModal({{ $county->id }}, '{{ addslashes($county->name) }}')" class="btn btn-primary" title="Szerkesztés">
                                    ✏️ Szerkesztés
                                </button>

                                {{-- Törlés form --}}
                                <button onclick="deleteCountyModal({{ $county->id }})" class="btn btn-danger" title="Törlés">
                                    🗑️ Törlés
                                </button>
                               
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
                    <strong>Megye neve:</strong>
                    <span id="showModalName"></span>
                </div>
            </div>
        </div>
    </div>

    {{-- Edit Modal --}}
    <div id="editModal" class="modal" style="display: none;">
        <div class="modal-content">
            <span class="close" onclick="closeModal('editModal')">&times;</span>
            <h2>Megye szerkesztése</h2>
            <form id="editForm" method="POST">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label for="editName">Megye neve:</label>
                    <input type="text" id="editName" name="name" class="form-control" required>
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
            <h2>Új megye létrehozása</h2>
            <form action="{{ route('counties.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="createName">Megye neve:</label>
                    <input type="text" id="createName" name="name" class="form-control" required>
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
                <p>Biztosan törölni szeretnéd a következő megyét?</p>
                <p><strong id="deleteCountyName"></strong></p>
            </div>
            <form id="deleteForm" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-actions">
                    <button type="submit" class="btn btn-danger">🗑️ Törlés</button>
                    <button type="button" class="btn btn-secondary" onclick="closeModal('deleteModal')">❌ Mégse</button>
                </div>
            </form>
        </div>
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
        function showCountyModal(id, name) {
            document.getElementById('showModalTitle').textContent = name + ' megye';
            document.getElementById('showModalId').textContent = id;
            document.getElementById('showModalName').textContent = name;
            document.getElementById('showModal').style.display = 'block';
        }

        function editCountyModal(id, name) {
            document.getElementById('editName').value = name;
            document.getElementById('editForm').action = '/counties/' + id;
            document.getElementById('editModal').style.display = 'block';
        }

        function createCountyModal() {
            document.getElementById('createName').value = '';
            document.getElementById('createModal').style.display = 'block';
        }

        function deleteCountyModal(id, name) {
            document.getElementById('deleteCountyName').textContent = name;
            document.getElementById('deleteForm').action = '/counties/' + id;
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
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeModal('showModal');
                closeModal('editModal');
                closeModal('createModal');
                closeModal('deleteModal');
            }
        });
    </script>
@endsection