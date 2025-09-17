<?php
include 'config/database.php';
$awal = $_GET['awal'];
$tujuan = $_GET['tujuan'];
$query = "SELECT kode_angkot, GROUP_CONCAT(nama_jalan ORDER BY urutan_berangkat SEPARATOR ' → ') as rute, tarif_rute as tarif, ROUND(panjang_rute/0.5) as estimasi
FROM rute
JOIN jalan_dilalui USING(norute)
WHERE nama_jalan IN ('$awal', '$tujuan')
GROUP BY kode_angkot, tarif_rute, panjang_rute
HAVING rute LIKE '%$awal%' AND rute LIKE '%$tujuan%'";
$result = mysqli_query($conn, $query);
$data = [];
while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}
echo json_encode($data);
?>
