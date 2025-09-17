<?php
include 'config/database.php';
$query = "SELECT DISTINCT nama_jalan FROM jalan_dilalui ORDER BY nama_jalan ASC";
$result = mysqli_query($conn, $query);
$lokasi = [];
while ($row = mysqli_fetch_assoc($result)) {
    $lokasi[] = $row['nama_jalan'];
}
echo json_encode($lokasi);
?>
