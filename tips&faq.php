<?php
// Menghubungkan ke file db.php untuk koneksi database
include 'config/database.php'; // Path diperbaiki untuk koneksi database

// Inisialisasi array untuk menyimpan data tips dan faq
$tips = [];
$faq = [];

// Mengambil data dari tabel 'tips' di database
$resTips = mysqli_query($conn, "SELECT * FROM tips ORDER BY id ASC");
while ($row = mysqli_fetch_assoc($resTips)) {  // Mengambil data baris per baris dari hasil query
    $tips[] = $row;  // Menambahkan setiap data ke dalam array $tips
}

// Mengambil data dari tabel 'faq' di database
$resFAQ = mysqli_query($conn, "SELECT * FROM faq ORDER BY id ASC");
while ($row = mysqli_fetch_assoc($resFAQ)) {  // Mengambil data baris per baris dari hasil query
    $faq[] = $row;  // Menambahkan setiap data ke dalam array $faq
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Pusat Edukasi Ngangkot - Tips & FAQ</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="../assets/style_tips_faq.css"> <!-- Path CSS diperbaiki -->
  <style>
    /* CSS untuk tampilan tips */
    details[open] summary::after {
      content: "▲";
      float: right;
      font-weight: bold;
    }
    summary::after {
      content: "▼";
      float: right;
      font-weight: bold;
    }

    /* Styling untuk item tips */
    .tip-item:nth-child(odd) {
      background: #e0f2fe; /* biru muda */
    }
    .tip-item:nth-child(even) {
      background: #bae6fd; /* biru lebih terang */
    }
    .tip-item {
      transition: all 0.3s ease;
      cursor: pointer;
    }
    .tip-item:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 16px rgba(59, 130, 246, 0.3);
    }

    /* Styling untuk item FAQ */
    .faq-item {
      transition: background-color 0.3s ease;
      cursor: pointer;
    }
    .faq-item:hover {
      background-color: #dbeafe;
    }
  </style>
</head>
<body class="bg-gradient-to-r from-blue-100 to-blue-50 min-h-screen flex flex-col font-sans">

<main class="flex-grow max-w-4xl mx-auto p-4 w-full">
  <!-- Header Description -->
  <div class="text-center mb-6">
    <h1 class="text-2xl font-bold text-blue-800 mb-2">Pusat Edukasi Ngangkot</h1>
    <p class="text-gray-600 text-sm">Temukan tips berguna dan jawaban atas pertanyaan seputar angkot untuk perjalanan yang aman dan nyaman</p>
  </div>

  <!-- Search Box -->
  <div class="mb-6 max-w-md mx-auto w-full">
    <input id="searchInput" type="search" placeholder="Cari jawaban seputar angkot..." class="w-full px-4 py-3 rounded-lg border border-blue-300 focus:outline-none focus:ring-2 focus:ring-blue-500" onkeyup="filterContent()" />
  </div>

  <!-- Tabs for Tips and FAQ -->
  <div class="flex justify-center mb-8 space-x-4">
    <button id="tabTips" onclick="showTab('tips')" class="px-5 py-2 rounded-full font-semibold bg-blue-500 text-white shadow-md hover:bg-blue-600 transition">Tips</button>
    <button id="tabFaq" onclick="showTab('faq')" class="px-5 py-2 rounded-full font-semibold bg-blue-100 text-blue-600 hover:bg-blue-200 transition">FAQ</button>
  </div>

  <!-- Tips Section -->
  <section id="contentTips" class="space-y-5">
    <h2 class="text-xl font-bold text-blue-700 mb-4 text-center">Tips Aman & Nyaman Naik Angkot</h2>
    <div class="grid md:grid-cols-2 gap-6">
      <?php foreach($tips as $tip): ?>
        <div class="rounded-xl p-5 shadow-lg border border-blue-300 tip-item">
          <h3 class="font-semibold text-blue-800 mb-2"><?php echo htmlspecialchars($tip['judul']); ?></h3>
          <p class="text-gray-700 text-sm leading-relaxed"><?php echo htmlspecialchars($tip['deskripsi']); ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- FAQ Section -->
  <section id="contentFaq" class="hidden space-y-4">
    <h2 class="text-xl font-bold text-blue-700 mb-4 text-center">Pertanyaan yang Sering Diajukan (FAQ)</h2>
    <div>
      <?php foreach($faq as $f): ?>
        <details class="rounded-xl p-5 shadow-md border border-blue-300 faq-item">
          <summary class="font-semibold text-blue-800 text-lg"><?php echo htmlspecialchars($f['pertanyaan']); ?></summary>
          <p class="mt-3 text-gray-700 text-sm leading-relaxed"><?php echo htmlspecialchars($f['jawaban']); ?></p>
        </details>
      <?php endforeach; ?>
    </div>
  </section>
</main>

  <!-- Section: Logout & Dashboard -->
        <section class="flex justify-center space-x-8 mt-8 mb-6">
            <!-- Tombol Dashboard -->
            <a href="index.php" class="px-8 py-3 bg-blue-500 hover:bg-blue-600 text-white font-semibold rounded-lg shadow-md transition duration-200 text-center">
                Dashboard
            </a>
        </section>

<!-- Footer -->

<script>
// Fungsi untuk menampilkan tab dan menyaring konten
const menuBtn = document.getElementById('menuBtn');
const sidebarMenu = document.getElementById('sidebarMenu');
const closeBtn = document.getElementById('closeBtn');

menuBtn.addEventListener('click', () => {
  sidebarMenu.classList.remove('-translate-x-full');
});

closeBtn.addEventListener('click', () => {
  sidebarMenu.classList.add('-translate-x-full');
});

// Fungsi untuk menampilkan tab Tips atau FAQ
function showTab(tab) {
  const tipsSection = document.getElementById('contentTips');
  const faqSection = document.getElementById('contentFaq');
  const tabTipsBtn = document.getElementById('tabTips');
  const tabFaqBtn = document.getElementById('tabFaq');

  if (tab === 'tips') {
    tipsSection.classList.remove('hidden');
    faqSection.classList.add('hidden');

    tabTipsBtn.classList.add('bg-blue-500', 'text-white');
    tabTipsBtn.classList.remove('bg-blue-100', 'text-blue-600');

    tabFaqBtn.classList.add('bg-blue-100', 'text-blue-600');
    tabFaqBtn.classList.remove('bg-blue-500', 'text-white');
  } else {
    tipsSection.classList.add('hidden');
    faqSection.classList.remove('hidden');

    tabFaqBtn.classList.add('bg-blue-500', 'text-white');
    tabFaqBtn.classList.remove('bg-blue-100', 'text-blue-600');

    tabTipsBtn.classList.add('bg-blue-100', 'text-blue-600');
    tabTipsBtn.classList.remove('bg-blue-500', 'text-white');
  }

  document.getElementById('searchInput').value = '';
  filterContent();
}

// Fungsi untuk menyaring konten berdasarkan input pencarian
function filterContent() {
  const input = document.getElementById('searchInput').value.toLowerCase().trim();
  if (!input) {
    showAllItems();
    return;
  }

  const keywords = input.split(/\s+/);

  const tipsVisible = !document.getElementById('contentTips').classList.contains('hidden');

  if (tipsVisible) {
    const tipsItems = document.querySelectorAll('.tip-item');
    tipsItems.forEach(item => {
      const title = item.querySelector('h3').textContent.toLowerCase();
      const desc = item.querySelector('p').textContent.toLowerCase();

      const matches = keywords.every(kw => title.includes(kw) || desc.includes(kw));
      item.style.display = matches ? '' : 'none';
    });
  } else {
    const faqItems = document.querySelectorAll('.faq-item');
    faqItems.forEach(item => {
      const summary = item.querySelector('summary').textContent.toLowerCase();
      const answer = item.querySelector('p').textContent.toLowerCase();

      const matches = keywords.every(kw => summary.includes(kw) || answer.includes(kw));
      item.style.display = matches ? '' : 'none';
    });
  }
}

// Fungsi untuk menampilkan semua item
function showAllItems() {
  document.querySelectorAll('.tip-item').forEach(i => i.style.display = '');
  document.querySelectorAll('.faq-item').forEach(i => i.style.display = '');
}

showTab('tips');
</script>

</body>
</html>