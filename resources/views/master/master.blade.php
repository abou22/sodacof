<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta name="description" content="">
        <meta name="author" content="">
        
        <title>SODACOF - {{ isset($titrePage) ? $titrePage : 'Accueil' }}</title>
        <link rel="shortcut icon" type="image/png" href="{{asset('assets/images/logo2.png')}}">
        @include('includes.stylesheet')
    </head>

    <body>
        <!-- Header -->
        @include('includes.header')

        <!-- Content -->
        @yield('content')

        <!-- Footer -->
        @include('includes.foot')

        <!-- Scripts -->
        @include('includes.javascript')
    </body>
</html>