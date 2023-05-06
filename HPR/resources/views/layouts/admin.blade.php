<!DOCTYPE html>
    <html lang="en">
        <head>
            <title>HPR ADMIN</title>
            <meta charset="utf-8">
            <meta name="viewport" content="width=device-width, initial-scale=1">
            <!-- Bootstrap CSS -->
            <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
            <!-- jQuery library -->
            <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
            <!-- Bootstrap JS -->
            <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

            <link rel="stylesheet" href="{{ asset('css/admin.css') }}">

            <!-- Font Awesome -->
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" />

            <!-- Notify JS -->
            <script src="{{ asset('js/notify.min.js') }}"></script>

        </head>
    <body>
        <x-admin-side-menu></x-admin-side-menu>
        <main class="col-md-10">
            @yield('content')
        </main>
    </body>
</html>