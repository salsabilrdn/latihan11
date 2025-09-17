<?php
session_start(); // Mulai sesi, pastikan ini adalah baris pertama tanpa output sebelumnya

$pageTitle = "Lapor Dinas!"; // Judul halaman

include 'config/database.php'; // Path diperbaiki untuk koneksi database

// Ambil semua data keluhan dari database
$queryKeluhan = "SELECT tgl_keluhan, tujuan_keluhan, isi_keluhan, lampiran FROM keluhan";
$resultKeluhan = mysqli_query($conn, $queryKeluhan);

if (!$resultKeluhan) {
    die("Query gagal: " . mysqli_error($conn)); // Debugging jika query gagal
}

$keluhan = mysqli_fetch_all($resultKeluhan, MYSQLI_ASSOC);

// Pisahkan data menjadi "Sudah Direspons" dan "Belum Direspons"
$laporanSudahDirespons = array_slice($keluhan, 0, 2); // Asumsi 2 laporan pertama sudah direspons
$laporanBelumDirespons = array_slice($keluhan, 2); // Sisanya belum direspons

// Hitung total keluhan
$totalLaporanSudahDirespons = count($laporanSudahDirespons);
$totalLaporanBelumDirespons = count($laporanBelumDirespons);
$totalSemuaLaporan = $totalLaporanSudahDirespons + $totalLaporanBelumDirespons;
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?php echo htmlspecialchars($pageTitle); ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    .tab-button.active {
      background-color: #3b82f6; /* bg-blue-600 */
      color: white;
    }
    .tab-button:hover {
      background-color: #60a5fa; /* bg-blue-400 */
      color: white;
    }
    .hidden {
      display: none;
    }
  </style>
</head>
<body class="bg-gradient-to-r from-blue-100 to-blue-50 min-h-screen flex flex-col font-sans">

<main class="flex-grow max-w-4xl mx-auto p-4 w-full">
  <div class="bg-white rounded-xl p-6 shadow-lg border border-blue-200">
    <h2 class="text-4xl font-bold text-blue-700 text-center mb-6">Riwayat Lapor Dinas</h2>

    <div class="flex bg-blue-100 rounded-full p-1 mb-6">
        <button id="tabSemua" class="tab-button active flex-1 py-2 px-4 rounded-full text-blue-800 font-semibold transition-all duration-200" onclick="showTab('contentSemua')">
            Semua (<?php echo $totalSemuaLaporan; ?>)
        </button>
        <button id="tabSudahDirespons" class="tab-button flex-1 py-2 px-4 rounded-full text-green-800 font-semibold transition-all duration-200" onclick="showTab('contentSudahDirespons')">
            Sudah Direspons (<?php echo $totalLaporanSudahDirespons; ?>)
        </button>
        <button id="tabBelumDirespons" class="tab-button flex-1 py-2 px-4 rounded-full text-red-800 font-semibold transition-all duration-200" onclick="showTab('contentBelumDirespons')">
            Belum Direspons (<?php echo $totalLaporanBelumDirespons; ?>)
        </button>
    </div>

    <div id="contentSemua" class="laporan-content space-y-4">
        <?php foreach ($keluhan as $laporan): ?>
            <details class="bg-white rounded-lg p-4 shadow border border-blue-200">
                <summary class="font-bold text-blue-700 cursor-pointer"><?php echo htmlspecialchars($laporan['tujuan_keluhan']); ?></summary>
                <div class="mt-4 text-gray-700 text-sm">
                    <p><strong>Tanggal:</strong> <?php echo htmlspecialchars($laporan['tgl_keluhan']); ?></p>
                    <p><strong>Isi Keluhan:</strong> <?php echo htmlspecialchars($laporan['isi_keluhan']); ?></p>
                    <p><strong>Lampiran:</strong> <?php echo $laporan['lampiran'] ? '<a href="uploads/' . htmlspecialchars($laporan['lampiran']) . '" target="_blank" class="text-blue-600 hover:underline">Lihat Lampiran</a>' : 'Tidak ada lampiran'; ?></p>
                </div>
            </details>
        <?php endforeach; ?>
    </div>

    <div id="contentSudahDirespons" class="laporan-content space-y-4 hidden">
        <?php foreach ($laporanSudahDirespons as $laporan): ?>
            <details class="bg-white rounded-lg p-4 shadow border border-green-200">
                <summary class="font-bold text-green-700 cursor-pointer"><?php echo htmlspecialchars($laporan['tujuan_keluhan']); ?></summary>
                <div class="mt-4 text-gray-700 text-sm">
                    <p><strong>Tanggal:</strong> <?php echo htmlspecialchars($laporan['tgl_keluhan']); ?></p>
                    <p><strong>Isi Keluhan:</strong> <?php echo htmlspecialchars($laporan['isi_keluhan']); ?></p>
                    <p><strong>Lampiran:</strong> <?php echo $laporan['lampiran'] ? '<a href="uploads/' . htmlspecialchars($laporan['lampiran']) . '" target="_blank" class="text-blue-600 hover:underline">Lihat Lampiran</a>' : 'Tidak ada lampiran'; ?></p>
                    <p class="mt-4 text-green-700 font-semibold">Laporan ini telah ditanggapi oleh pihak terkait.</p>
                </div>
            </details>
        <?php endforeach; ?>
    </div>

    <div id="contentBelumDirespons" class="laporan-content space-y-4 hidden">
        <?php foreach ($laporanBelumDirespons as $laporan): ?>
            <details class="bg-white rounded-lg p-4 shadow border border-red-200">
                <summary class="font-bold text-red-700 cursor-pointer"><?php echo htmlspecialchars($laporan['tujuan_keluhan']); ?></summary>
                <div class="mt-4 text-gray-700 text-sm">
                    <p><strong>Tanggal:</strong> <?php echo htmlspecialchars($laporan['tgl_keluhan']); ?></p>
                    <p><strong>Isi Keluhan:</strong> <?php echo htmlspecialchars($laporan['isi_keluhan']); ?></p>
                    <p><strong>Lampiran:</strong> <?php echo $laporan['lampiran'] ? '<a href="uploads/' . htmlspecialchars($laporan['lampiran']) . '" target="_blank" class="text-blue-600 hover:underline">Lihat Lampiran</a>' : 'Tidak ada lampiran'; ?></p>
                </div>
            </details>
        <?php endforeach; ?>
    </div>
  </div>
</main>

  <!-- Section: Logout & Dashboard -->
        <section class="flex justify-center space-x-8 mt-8 mb-6">
            <!-- Tombol Keluar Dari Akun -->
            <a href="lapor.php" class="px-8 py-3 bg-blue-500 hover:bg-blue-600 text-white font-semibold rounded-lg shadow-md transition duration-200 text-center">
                Kembali
            </a>

            <!-- Tombol Dashboard -->
            <a href="dashboard.php" class="px-8 py-3 bg-blue-500 hover:bg-blue-600 text-white font-semibold rounded-lg shadow-md transition duration-200 text-center">
                Dashboard
            </a>
        </section>

<!-- Footer -->
 


<script>
  function showTab(tabId) {
    const tabs = ['contentSemua', 'contentSudahDirespons', 'contentBelumDirespons'];
    tabs.forEach(id => {
      const tab = document.getElementById(id);
      if (id === tabId) {
        tab.classList.remove('hidden');
      } else {
        tab.classList.add('hidden');
      }
    });

    const buttons = ['tabSemua', 'tabSudahDirespons', 'tabBelumDirespons'];
    buttons.forEach(buttonId => {
      const button = document.getElementById(buttonId);
      if (buttonId === `tab${tabId.charAt(0).toUpperCase() + tabId.slice(1)}`) {
        button.classList.add('active');
      } else {
        button.classList.remove('active');
      }
    });
  }
</script>

</body>
</html>
