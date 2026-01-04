<!DOCTYPE html>
<html>
<head>
  <title>Keranjang Belanja</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
  <h2>Keranjang Belanja</h2>
  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif
  <table class="table">
    <tr>
      <th>Nama Produk</th>
      <th>Harga</th>
      <th>Aksi</th>
    </tr>
    @php $total = 0; @endphp
    @foreach($cart as $c)
      <tr>
        <td>{{ $c['nama'] }}</td>
        <td>Rp {{ number_format($c['harga'], 0, ',', '.') }}</td>
        <td><a href="/remove/{{ $c['id'] }}" class="btn btn-danger btn-sm">Hapus</a></td>
      </tr>
      @php $total += $c['harga']; @endphp
    @endforeach
  </table>
  <h4>Total: Rp {{ number_format($total, 0, ',', '.') }}</h4>
  <a href="/" class="btn btn-secondary">Kembali Belanja</a>
</body>
</html>
