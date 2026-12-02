<!DOCTYPE html>
<html lang="id">
<head>
  @include('landing.layout.head')
</head>
<body>

  @include('landing.layout.header')

  <!-- Main Content -->
  <main>
    @yield('content')
  </main>

  @include('landing.layout.footer')

  @include('landing.layout.script')
  @yield('scripts')
</body>
</html>
