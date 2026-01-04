<!DOCTYPE html>
<html>
<head>
  <title>Detail Produk</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
  <h2>{{ $product['nama'] }}</h2>
  <img src="/images/{{ $product['gambar'] }}" width="300">
  <p>{{ $product['deskripsi'] }}</p>
  <h4>Rp {{ number_format($product['harga'], 0, ',', '.') }}</h4>
  <a href="/add-to-cart/{{ $product['id'] }}" class="btn btn-success">Tambahkan ke Keranjang</a>
  <a href="/" class="btn btn-secondary">Kembali</a>
</body>
</html>
