<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', config('app.name'))</title>

  <!-- Bootstrap 5 (CDN) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    .star { color: #f6c944; } /* gold stars */
    .star-empty { color: #e3e3e3; }
    .poster-thumb {
  width: 100%;
  height: 160px;      /* smaller height */
  object-fit: cover;  /* makes image fill area without distortion */
  border-radius: 8px; /* adds slight rounded corners for a clean look */
}

  </style>
</head>
<body class="bg-light">
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
      <a class="navbar-brand" href="{{ route('movies.index') }}">Movie Reviews</a>

      <div>
        <a href="{{ route('movies.create') }}" class="btn btn-outline-light btn-sm">Add Movie</a>
      </div>
    </div>
  </nav>

  <div class="container mt-3">

    {{-- ✅ Back arrow (hidden on index page) --}}
    @if (!Request::routeIs('movies.index'))
      <a href="{{ url()->previous() }}" class="btn btn-outline-secondary back-btn">
        <i class="bi bi-arrow-left"></i> Back
      </a>
    @endif

    {{-- ✅ Success message --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- ✅ Error message --}}
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- ✅ Validation errors --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>There were some problems with your input:</strong>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  @stack('scripts')
</body>
</html>
