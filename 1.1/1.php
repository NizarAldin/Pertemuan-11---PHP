<?php
  $nama    = "Nizar Aldin Rasyadi";
  $nim     = "25/568541/SV/27488";
  $prodi   = "Teknologi Rekayasa Perangkat Lunak";
  $kota    = "Kota Yogyakarta";
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Profil Mahasiswa</title>
  <style>
    table { border-collapse: collapse; width: 50%; }
    th, td { border: 1px solid #000; padding: 8px; }
    th { background-color: #d9d9d9; }
  </style>
</head>
<body>
  <h2>Profil Mahasiswa</h2>
  <table>
    <tr><th>Keterangan</th><th>Data</th></tr>
    <tr><td>Nama</td><td><?php echo $nama; ?></td></tr>
    <tr><td>NIM</td><td><?php echo $nim; ?></td></tr>
    <tr><td>Program Studi</td><td><?php echo $prodi; ?></td></tr>
    <tr><td>Asal Kota</td><td><?php echo $kota; ?></td></tr>
  </table>
</body>
</html>