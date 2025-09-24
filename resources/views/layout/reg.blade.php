<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" type="image/x-icon" href="{{ asset('images/logo-icon.png') }}">
  <title>NWD @yield('title')</title>
  <!-- <link rel="stylesheet" href="{{ asset('build/assets/app-a8ec7e5c.css') }}"> -->
  @vite('resources/css/app.css')
</head>
<body>
      <div class="h-screen">
        <div class="h-screen">
          @yield('content')
        </div>
      </div>
  <link rel="stylesheet" href="{{ asset('build/assets/app-ddee773b.js') }}">
</body>
</html>