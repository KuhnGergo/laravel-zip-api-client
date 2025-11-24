@extends('layouts.app')

@section('title', 'Város szerkesztése')

@section('content')
    <div class="container">
        <h1>Város szerkesztése</h1>

        {{-- Flash üzenetek és hibák --}}
        @include('counties.flash')

        <form action="{{ route('cities.update', $entity->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="name" class="form-label">Város neve</label>
                <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $entity->name) }}" required>
            </div>

            <div class="mb-3">
                <label for="county_id" class="form-label">Megye</label>
                <select name="county_id" id="county_id" class="form-control" required>
                    <option value="">-- Válassz megyét --</option>
                    @foreach($counties as $county)
                        <option value="{{ $county->id }}" 
                            {{ old('county_id', $entity->county_id) == $county->id ? 'selected' : '' }}>
                            {{ $county->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="zip_code" class="form-label">Irányítószám</label>
                <input type="text" name="zip_code" id="zip_code" class="form-control" 
                       value="{{ old('zip_code', $entity->zip_code) }}" required>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-success">
                    <i class="fa fa-save"></i> Mentés
                </button>
                <a href="{{ route('cities.index') }}" class="btn btn-secondary">
                    <i class="fa fa-cancel"></i> Mégse
                </a>
            </div>
        </form>
    </div>
@endsection
