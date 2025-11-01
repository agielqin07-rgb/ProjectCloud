<?php include 'koneksi.php'; ?>

<?php
if (isset($_POST['submit'])) {
  $nama = $_POST['nama'];
  $email = $_POST['email'];
  $alamat = $_POST['alamat'];

  $query = "INSERT INTO users (nama, email, alamat) VALUES ('$nama', '$email', '$alamat')";
  mysqli_query($conn, $query);
  header("Location: index.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Data</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-light">
<div class="container py-5">
  <div class="card p-4 shadow-lg rounded-4 bg-secondary">
    <h3 class="text-warning mb-3 text-center">Tambah Data</h3>
    <form method="POST">
      <div class="mb-3">
        <label>Nama</label>
        <input type="text" name="nama" class="form-control" required>
      </div>
      <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" required>
      </div>
      <div class="mb-3">
        <label>Alamat</label>
        <textarea name="alamat" class="form-control" rows="3" required></textarea>
      </div>
      <div class="text-center">
        <button type="submit" name="submit" class="btn btn-warning">Simpan</button>
        <a href="index.php" class="btn btn-light">Kembali</a>
      </div>
    </form>
  </div>
</div>
</body>
</html>
