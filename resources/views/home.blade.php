<!DOCTYPE html>
<html>
<head>
  <title>Toko Elektronik</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
  <h2 class="mb-4">Daftar Produk Elektronik</h2>
  <div class="row">
    @foreach($products as $p)
      <div class="col-md-4 mb-4">
        <div class="card">
          <img src="{{ asset('images/' . $p['gambar']) }}" class="img-fluid rounded" style="width: 250px; height: 200px; object-fit: cover;" alt="{{ $p['nama'] }}">
          <div class="card-body">
            <h5>{{ $p['nama'] }}</h5>
            <p>Rp {{ number_format($p['harga'], 0, ',', '.') }}</p>
            <a href="/produk/{{ $p['id'] }}" class="btn btn-primary">Lihat Detail</a>
          </div>
        </div>
      </div>
    @endforeach
  </div>
</body>
</html>
