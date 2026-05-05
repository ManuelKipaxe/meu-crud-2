<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Produtos')</title>
  <link rel="preconnect" href="https://fonts.bunny.net">
  <link href="https://fonts.bunny.net/css?family=dm-sans:400,500|syne:700" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/crud.css') }}">
</head>
<body>
  <div class="container">
    @yield('content')
  </div>
</body>
</html>
