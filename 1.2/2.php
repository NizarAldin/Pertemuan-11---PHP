<?php
function hitungIMT($berat, $tinggi) {
  $imt = $berat / ($tinggi * $tinggi);
  if ($imt < 18.5) {
    return 'Kurus';
  } elseif ($imt < 25) {
    return 'Normal';
  } elseif ($imt < 30) {
    return 'Gemuk';
  } else {
    return 'Obesitas';
  }
}
$berat  = 65;
$tinggi = 1.70;
$imt    = $berat / ($tinggi * $tinggi);
$kategori = hitungIMT($berat, $tinggi);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kalkulator IMT</title>
</head>
<body>
  <h2>Hasil Perhitungan IMT</h2>
  <p>Berat Badan  : <?php echo $berat; ?> kg</p>
  <p>Tinggi Badan : <?php echo $tinggi * 100; ?> cm</p>
  <p>Nilai IMT    : <?php echo round($imt, 2); ?></p>
  <p>Kategori     : <?php echo $kategori; ?></p>
</body>
</html>