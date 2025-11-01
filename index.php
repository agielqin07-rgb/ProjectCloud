<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>CRUD Gacor PHP</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-light">
<div class="container py-5">
  <div class="card shadow-lg p-4 rounded-4 bg-secondary">
    <h2 class="text-center mb-4 text-warning">🔥SISTEM INFORMASI CRUD🔥</h2>
    <a href="add.php" class="btn btn-warning mb-3">+ Tambah Data</a>
    <table class="table table-dark table-hover table-striped align-middle text-center">
      <thead class="table-warning text-dark">
        <tr>
          <th>No</th>
          <th>Nama</th>
          <th>Email</th>
          <th>Alamat</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
      <?php
      $no = 1;
      $data = mysqli_query($conn, "SELECT * FROM users ORDER BY id DESC");
      while ($row = mysqli_fetch_assoc($data)) {
      ?>
        <tr>
          <td><?= $no++; ?></td>
          <td><?= htmlspecialchars($row['nama']); ?></td>
          <td><?= htmlspecialchars($row['email']); ?></td>
          <td><?= htmlspecialchars($row['alamat']); ?></td>
          <td>
            <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-info">Edit</a>
            <a href="delete.php?id=<?= $row['id']; ?>" onclick="return confirm('Yakin hapus data ini?')" class="btn btn-sm btn-danger">Hapus</a>
          </td>
        </tr>
      <?php } ?>
      </tbody>
    </table>
  </div>
</div>
</body>
</html>
