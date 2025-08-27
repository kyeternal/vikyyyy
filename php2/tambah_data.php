<?php 
include "koneksi.php"; 

if(isset($_POST['simpan'])){
  $nama   = $_POST['nama'];
  $alamat = $_POST['alamat'];
  $email  = $_POST['email'];

  mysqli_query($koneksi, "INSERT INTO siswa (nama, alamat, email) VALUES ('$nama','$alamat','$email')");
  header("Location: index.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Form Tambah</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
  <h1> Tambah Data</h1>
  <form method="post">
    <label>Nama:</label>
    <input type="text" name="nama" required>

    <label>Alamat:</label>
    <input type="text" name="alamat" required>

    <label>Email:</label>
    <input type="email" name="email" required>

    <button class="btn" type="submit" name="simpan">Simpan</button>
    <a class="btn back" href="index.php">Kembali</a>
  </form>
</div>
</body>
</html>
