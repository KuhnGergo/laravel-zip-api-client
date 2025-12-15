<!DOCTYPE html>
<html>
<head>
    <title>{{ config('app.name', 'LaravelApp') }}</title>
</head>
<body>
<p>{{ __('Tisztelt Címzett') }}</p>
<p>{{ __('Tájékoztatjuk, hogy nyilvántartásunkban az alábbi gyártók szerepelnek:') }}</p>

<table>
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

<p>{{ __('Üdvözlettel,') }}<br>
   {{ __('Nyilvántartó') }}<br>
   tel: +36......<br>
   email: info@example.com<br>
</p>
</body>
</html>