<!DOCTYPE html>
    <html>
    <head>
        <title>CarLog</title>
    </head>

    <body>
    <p>Tisztelt Címzett</p>
    <p>Tájékoztatjuk, hogy nyilvántartásunkban az alábbi városok szerepelnek:</p>
    @if($countyId)
        <p><strong>Megye ID:</strong> {{ $countyId }}</p>
    @endif
    @if($letter)
        <p><strong>Kezdőbetű:</strong> {{ $letter }}</p>
    @endif
    <br>
    <table class="center">
        <thead>
        <tr>
            <th class="header" colspan="3">{{ __('Városok') }}</th>
        </tr>
        <tr>
            <th>#</th>
            <th class="search-field">{{ __('Város Név') }}</th>
            <th class="search-field">{{ __('Megye ID') }}</th>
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
                    <td>{{$entity->county_id}}</td>
                </tr>
                @endforeach
        </tbody>
    </table>
    <p>Üdvözlettel,<br>
        Nyilvántartó<br>
        tel: +36......<br>
        email: info@nyilvantarto.hu<br>
    </p>
    </body>
    </html>
