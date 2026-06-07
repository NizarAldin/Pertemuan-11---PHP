<?php
$namaBulan     = date('F');
$totalHari     = (int) date('t');
$hariIni       = (int) date('j');
$hariTersisa   = $totalHari - $hariIni;
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Info Bulan</title>
</head>
<body>
  <h2>Informasi Bulan Ini</h2>
  <p>Nama Bulan       : <?php echo $namaBulan; ?></p>
  <p>Tanggal Sekarang : <?php echo $hariIni; ?></p>
  <p>Total Hari       : <?php echo $totalHari; ?> hari</p>
  <p>Hari Tersisa     : <?php echo $hariTersisa; ?> hari</p>
</body>
</html>