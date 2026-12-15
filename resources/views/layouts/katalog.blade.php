<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Kedai Noubi</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-dark mb-4"><div class="container">
<a class="navbar-brand" href="{{ route('katalog.index') }}">Kedai Noubi</a>
<form action="{{ route('katalog.track') }}" class="d-flex gap-2"><input name="code" class="form-control form-control-sm" placeholder="Kode pesanan" required><button class="btn btn-sm btn-warning">Cek</button></form>
</div></nav>
<main class="container pb-5">
@foreach (['success' => 'success', 'error' => 'danger'] as $key => $color)
  @if (session($key))<div class="alert alert-{{ $color }}">{{ session($key) }}</div>@endif
@endforeach
@if ($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
@yield('content')
</main>
</body>
</html>
