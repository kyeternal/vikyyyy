<?php include "koneksi.php"; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Siswa</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
  <h1> Data Siswa</h1>
  <a class="btn back" href="index.php">Kembali ke Menu</a>
  <table>
    <tr>
      <th>No</th>
      <th>Nama</th>
      <th>Alamat</th>
      <th>Email</th>
      <th>Aksi</th>
    </tr>
    <?php
    $no=1;
    $query = mysqli_query($koneksi, "SELECT * FROM siswa ORDER BY id DESC");
    while($data = mysqli_fetch_array($query)){ ?>
      <tr>
        <td><?= $no++; ?></td>
        <td><?= $data['nama']; ?></td>
        <td><?= $data['alamat']; ?></td>
        <td><?= $data['email']; ?></td>
        <td>
          <a class="btn edit" href="edit.php?id=<?= $data['id']; ?>"> Edit</a>
          <a class="btn delete" href="hapus.php?id=<?= $data['id']; ?>" onclick="return confirm('Yakin hapus data ini?')"> Hapus</a>
        </td>
      </tr>
    <?php } ?>
  </table>
</div>
</body>
</html>
