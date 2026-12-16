<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Postpartum Care')</title>
  @stack('meta')
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;1,600&family=Poppins:wght@400;500;600;700;800&display=swap"
    rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <link rel="stylesheet" href="/css/global.css">
  @stack('styles')
</head>

<body @hasSection('body-class') class="@yield('body-class')" @endif>
  @yield('content')

  <script>
    window.__APP__ = {
      csrfToken: @json(csrf_token()),
      user: @json(auth()->user()?->toClientArray()),
    };
  </script>
  @stack('scripts')
</body>

</html>
