@extends('layouts.app')

@section('title', 'Város részletei')

@section('content')
    <div class="container">
        <h1>{{ $entity->name }}</h1>

        <div class="details-card">
            <div class="detail-row">
                <strong>Azonosító:</strong>
                <span>{{ $entity->id }}</span>
            </div>

            <div class="detail-row">
                <strong>Város neve:</strong>
                <span>{{ $entity->name }}</span>
            </div>

            <div class="detail-row">
                <strong>Irányítószám:</strong>
                <span>{{ $entity->zip_code }}</span>
            </div>

            <div class="detail-row">
                <strong>Megye:</strong>
                <span>{{ $entity->county->name ?? 'N/A' }}</span>
            </div>
        </div>

        <div class="actions">
            <a href="{{ route('cities.index') }}" class="btn btn-secondary">
                <i class="fa fa-arrow-left"></i> Vissza
            </a>
        </div>
    </div>

    <style>
        .details-card {
            background: white;
            padding: 20px;
            margin: 20px 0;
            border: 1px solid #dee2e6;
            border-radius: 5px;
        }

        .detail-row {
            display: flex;
            padding: 10px 0;
            border-bottom: 1px solid #f0f0f0;
        }

        .detail-row:last-child {
            border-bottom: none;
        }

        .detail-row strong {
            width: 200px;
            color: #333;
        }

        .detail-row span {
            flex: 1;
            color: #666;
        }

        .actions {
            margin-top: 20px;
        }
    </style>
@endsection
