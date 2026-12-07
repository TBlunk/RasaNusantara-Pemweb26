<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title')</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}" />
  </head>
  <body>
    @include('partials.sidebar')

    <section class="home-section">
      <header class="topbar">
        <h1>@yield('judul')</h1>
        <span class="badge-mitra">Laravel &middot; Rasa Nusantara</span>
      </header>

      <main class="home-content">
        @yield('content')
      </main>
    </section>
  </body>
</html>
