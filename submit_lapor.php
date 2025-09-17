<?php
include 'config/database.php'; // Path diperbaiki untuk koneksi database
session_start(); // Mulai sesi untuk mendapatkan idpeng

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tujuan = mysqli_real_escape_string($conn, $_POST['tujuan']);
    $keluhan = mysqli_real_escape_string($conn, $_POST['keluhan']);
    $lampiran = NULL; // Default NULL jika tidak ada file
    $idpeng = isset($_SESSION['idpeng']) ? $_SESSION['idpeng'] : 'PG001'; // Ambil idpeng dari sesi

    // Proses file upload
    $uploadDir = 'uploads/'; // Direktori penyimpanan file
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true); // Buat folder jika belum ada
    }

    if (isset($_FILES['lampiran']) && $_FILES['lampiran']['error'] === UPLOAD_ERR_OK) {
        $fileName = basename($_FILES['lampiran']['name']);
        $targetFilePath = $uploadDir . $fileName;

        // Pindahkan file ke direktori tujuan
        if (move_uploaded_file($_FILES['lampiran']['tmp_name'], $targetFilePath)) {
            $lampiran = $fileName; // Simpan nama file untuk database
        } else {
            die('Gagal mengunggah file.');
        }
    }

    // Buat idkeluhan unik
    $result = mysqli_query($conn, "SELECT idkeluhan FROM keluhan ORDER BY idkeluhan DESC LIMIT 1");
    $row = mysqli_fetch_assoc($result);
    $lastId = $row ? $row['idkeluhan'] : 'KL000'; // Jika tidak ada data, mulai dari KL000
    $newIdNumber = (int)substr($lastId, 2) + 1; // Ambil angka terakhir dan tambahkan 1
    $idkeluhan = 'KL' . str_pad($newIdNumber, 3, '0', STR_PAD_LEFT); // Format jadi KL001, KL002, dst.

    // Simpan data ke database
    $query = "INSERT INTO keluhan (idkeluhan, tgl_keluhan, tujuan_keluhan, isi_keluhan, lampiran, idpeng) 
              VALUES ('$idkeluhan', NOW(), '$tujuan', '$keluhan', " . ($lampiran ? "'$lampiran'" : "NULL") . ", '$idpeng')";
    if (mysqli_query($conn, $query)) {
        header('Location: lapor.php?notif=success');
        exit;
    } else {
        echo 'Gagal menyimpan laporan: ' . mysqli_error($conn);
    }
}
?>
