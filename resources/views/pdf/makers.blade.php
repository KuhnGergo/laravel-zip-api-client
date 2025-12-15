@extends('pdf')

@section('content')
    <table class="center">
        <thead>
            <tr>
                <th colspan="2">{{ __('Gyártók') }}</th>
            </tr>
            <tr>
                <th>#</th>
                <th>{{ __('Megnevezés') }}</th>
            </tr>
        </thead>
        <tbody>
        @foreach($entities as $entity)
            <tr class="{{ $loop->even ? 'even' : 'odd' }}">
                <td>{{ $entity->id }}</td>
                <td>{{ $entity->name }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endsection
