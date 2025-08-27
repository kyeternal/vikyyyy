<?php 
include "koneksi.php"; 
$id = $_GET['id'];
$data = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM siswa WHERE id='$id'"));

if(isset($_POST['update'])){
  $nama   = $_POST['nama'];
  $alamat = $_POST['alamat'];
  $email  = $_POST['email'];

  mysqli_query($koneksi, "UPDATE siswa SET nama='$nama', alamat='$alamat', email='$email' WHERE id='$id'");
  header("Location: index.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Data</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
  <h1>✏️ Edit Data</h1>
  <form method="post">
    <label>Nama:</label>
    <input type="text" name="nama" value="<?= $data['nama']; ?>" required>

    <label>Alamat:</label>
    <input type="text" name="alamat" value="<?= $data['alamat']; ?>" required>

    <label>Email:</label>
    <input type="email" name="email" value="<?= $data['email']; ?>" required>

    <button class="btn edit" type="submit" name="update">Update</button>
    <a class="btn back" href="index.php">⬅️ Kembali</a>
  </form>
</div>
</body>
</html>
