@extends('pdf')

@section('content')
<br>
<table class="center">
    <thead>
    <tr>
        <th class="header" colspan="3">{{ __('Városok') }}</th>
    </tr>
    <tr>
        <th>#</th>
        <th class="search-field">{{ __('Név') }}</th>
        <th class="search-field">{{ __('Irányítószám') }}</th>
        <th class="search-field">{{ __('Megye') }}</th>
    </tr>
    </thead>
    <tbody>
    @foreach($entities as $entity)
        @if($loop->iteration % 2 == 0)
            <tr class="even">
        @else
            <tr class="odd">
                @endif
                <td> {{$entity->id}}</td>
                <td>{{$entity->name}}</td>
                <td>{{$entity->postal_code}}</td>
                <td>{{$entity->county_id}}</td>
            </tr>
        @endforeach
    </tbody>
</table>
@endsection
