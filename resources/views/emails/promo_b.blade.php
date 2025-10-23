<doctype html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport"
              content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title>Campaign</title>
    </head>
    <body style="font-family:Arial, sans-serif">

    <h2>{{ $campaign->subject }}</h2>
    <p>{{ $user->name }}, bu həftənin seçilmiş təklifləri sizin üçün.</p>

    <p style="margin-top:24px">
        <a href="{{ $unsubscribe_url }}">Abunəliyi ləğv et</a>
    </p>
    </body>
    </html>
