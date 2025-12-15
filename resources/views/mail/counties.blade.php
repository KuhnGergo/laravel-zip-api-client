<!DOCTYPE html>
    <html>
    <head>
        <title>CarLog</title>
    </head>

    <body>
    <p>Tisztelt Címzett</p>
    <p>Tájékoztatjuk, hogy nyilvántartásunkban az alábbi megyék szerepelnek:</p>
    <br>
    <table class="center">
        <thead>
        <tr>
            <th class="header" colspan="2">{{ __('Megyék') }}</th>
        </tr>
        <tr>
            <th>#</th>
            <th class="search-field">{{ __('Megnevezés') }}</th>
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
	 