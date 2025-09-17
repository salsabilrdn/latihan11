<?php
session_start(); // Mulai sesi

// Cek apakah pengguna sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$pageTitle = "Dashboard";

// Ambil nama pengguna dari sesi
$namaPengguna = $_SESSION['user_name'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <link rel="stylesheet" href="assets/style_dashboard_ngangkot.css"> <!-- Path CSS diperbaiki -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="bg-gradient-to-r from-blue-100 to-blue-50 min-h-screen font-sans">
    <div class="app-layout">
        <header class="app-header">
            <div class="header-brand">
                <i class="fas fa-bus-alt logo-icon"></i>
                <h1 class="app-name">Ngangkot</h1>
            </div>
          
            <div class="header-user-menu">
                <button class="notification-icon"><i class="fas fa-bell"></i><span class="badge">2</span></button>
                <div class="user-avatar-container">
                    <img src="data:image/jpeg;base64,/9j/4AAQSkZJRgABAQAAAQABAAD/2wCEAAkGBxIHBhIQEBMTEhMVFQ8VEBYQDw8QEBUVFRIWFhgWFhUYHSggGBolGxYXITEiJSkrLy4uFyAzODMsNygtLisBCgoKDQ0NDg0NDysZFRkrLS0rKys3LS03LSs3KysrKy0tLSsrKysrKysrKysrKzcrKysrKysrKysrKysrKysrK//AABEIANgA6QMBIgACEQEDEQH/xAAbAAEAAgMBAQAAAAAAAAAAAAAABQYBAwQCB//EADUQAQABAwEFBQcDAwUAAAAAAAABAgMEMQUREiFRE0FhcZEiMoGhscHRQnLhFILwIzM0YqL/xAAVAQEBAAAAAAAAAAAAAAAAAAAAAf/EABYRAQEBAAAAAAAAAAAAAAAAAAABEf/aAAwDAQACEQMRAD8A+tgKgAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAMcUdWQAAAAAAAAAAAAAAAAAAAAAAAAGrIyKcejfVO7p1nyhpz82MSjrVOkfefBX712q9c4qp3yCQyNsVVTuojhjrPOfxDhuZFd2faqqn4zu9GoVB7ouVUaTMeUzDwA7rG1blvX2o8dfWEtiZ9GVyjlV0nX4dVbZid0gtoitm7R7SYor1/TPXwnxSqKAAAAAAAAAAAAAAAAAANWTfjHszVPdp4z0bUHtrI47/BGlOvnP8A4L12b1yaqtZeAVAAAAAABP7KzP6i1w1e9T846oBuxL/wDT5EVdNfLvBaBiJ3xvZRQAAAAAAAAAAAAAAAGKp4aZme7n6Kpcr7Suap1mZn1WTaFXDhV/tn58lZWJQAAAAAAAAAFi2Vc7TCp8N8emny3OxFbBq/0q48Yn1j+EqigAAAAAAAAAAAAAAAOXaX/Ar8vvCtrTlUdpjVU9aZ+irLEoAAAAAAAAACY2DpX/AG/dLI3YdHDizPWr6QkkUAAAAAAAAAAAAAAAAVjOs9hlVU92/fHlOizo3bWN2lrjjWnXy/gEGAqAAAAAADOrDv2RjdtkcU6U8/Oe78gmcS12GNTT0jn56z824EUAAAAAAAAAAAAAAAANQBX9pYX9Nc4qfcnTw8HCtlVMV07pjfE670Nm7Km3PFb9qOn6o/KpiMGZ5SwAAADrw8CvKnfpT1n7dQacbHnJu8NPxnuiOsrJj2Yx7UU06R8/FjGxqca3up+M98+bcigAAAAAAAAAAAAAAAAAAOS/tG3Z7989Kef8A6xDXdszPuUxHjVO/wCUOW5tG7X+rd+3dBgnL+HRke9Tz6xyn1R93ZFMTyr3fu3T+EXXdqr1qmfOZl4VEhOy+f8AuUerbb2RE63I/tiPyigFisbNt2ee7inrVz+WjsVOmuadJmPKZhvt59yjSufjz+phqyiEtbZqp96mKvL2Zdtnalu7rM0z/wBtPVFdwxTMVRvjnHhzhkAAAAAAAAAAAAAGu/fpx7fFVO6PnPkDYj8vatNnlT7U/wDmPj3o3N2hVkzuj2aekd/m41xNdGRmV5E+1PLpHKn0c4AAAAAAAAAAA22b9VirfTMx9PRKYu14q5XI3eMafGO5DALbTVFdO+J3x3THOGVZxcurFq9meXfE6SnsPLpy6OXKe+J1j+EV0AAAAAAAAA81VRRTMzyiOcg15ORGNa4qvhHfM9FdysmrJu8VXwjuh7zsqcq9v7o5Ux4flzKgAAAAAAAAAAAAAAAA927k2q4qpndMaPACx4GZGXb6VR70fePB1qrZuzYuxVTrH+bllxr8ZFmKo79fCeiK2gAAAAAIrbeTw0xbjv51eXdH+dEqq+Xd7fJqq6zy8o5QFaQFQAAAAAAAAAAAAAAAAAASGxsjssjgnSr69349EezE8M741jQFtGuxc7WzTV1iJbEUAAABqyq+DGrnpTV9FWBYlAAAAAAAAAAAAAAAAAAAAAAWDY9XFgx4TVHz3/d3AigAP//Z" alt="User Avatar" class="user-avatar">
                    <!-- Nama Pengguna Ditampilkan di Sini -->
                    <span class="user-name"><?php echo htmlspecialchars($namaPengguna); ?></span>
                    <i class="fas fa-chevron-down dropdown-arrow"></i>
                    <div class="dropdown-menu">
                        <a href="./profil.php">Profil Saya</a> <!-- Path diperbaiki -->
                        <a href="#">Riwayat Perjalanan</a>
                        <a href="#">Pengaturan</a>
                        <a href="./logout.php">Logout</a> <!-- Path diperbaiki -->
                    </div>
                </div>
            </div>
        </header>

        <main class="main-content">
            <section class="hero-section">
                <div class="hero-text">
                    <h2>Halo, <?php echo htmlspecialchars($namaPengguna); ?>!</h2>
                    <p>Siap untuk memulai perjalanan Anda berikutnya?</p>
                    <div class="quick-search-container">
                        <i class="fas fa-map-marker-alt"></i>
                        <input type="text" placeholder="Masukkan tujuan Anda...">
                        <button class="search-button">Cari Angkot</button>
                    </div>
                </div>
            </section>

            <section class="quick-access-cards">
                <div class="card">
                    <div class="card-icon" style="background-color: #e6f7ff; color: #1890ff;"><i class="fas fa-rocket"></i></div>
                    <h3>Mulai Perjalanan</h3>
                    <p>Rencanakan dan mulai perjalanan Anda sekarang.</p>
                    <a href="navigasi.php" class="card-link">Mulai Sekarang <i class="fas fa-arrow-right"></i></a>
                </div>
                <div class="card">
                    <div class="card-icon" style="background-color: #f9f0ff; color: #722ed1;"><i class="fas fa-map-signs"></i></div>
                    <h3>Lihat Trayek</h3>
                    <p>Jelajahi semua trayek angkot yang tersedia.</p>
                    <a href="lihattrayekposisi.php" class="card-link">Lihat Semua Trayek <i class="fas fa-arrow-right"></i></a>
                </div>
                <div class="card">
                    <div class="card-icon" style="background-color: #fffbe6; color: #faad14;"><i class="fas fa-book-open"></i></div>
                    <h3>Edukasi</h3>
                    <p>Pelajari tips dan informasi seputar transportasi.</p>
                    <a href="tips&faq.php" class="card-link">Baca Selengkapnya <i class="fas fa-arrow-right"></i></a>
                </div>
                 <div class="card">
                    <div class="card-icon" style="background-color: #e6fffb; color: #13c2c2;"><i class="fas fa-exclamation-triangle"></i></div>
                    <h3>Lapor Dinas</h3>
                    <p>Sampaikan keluhan atau masukan Anda.</p>
                    <a href="lapor.php" class="card-link">Buat Laporan <i class="fas fa-arrow-right"></i></a> <!-- Path diperbaiki -->
                </div>
                </section>

            <section class="current-trip-info">
                <h3>Perjalanan Anda Saat Ini</h3>
                <div class="trip-card empty">
                    <i class="fas fa-info-circle"></i>
                    <p>Anda tidak memiliki perjalanan aktif saat ini.</p>
                    <a href="#" class="btn-primary">Mulai Perjalanan Baru</a>
                </div>
                </section>

        </main>

        <footer class="app-footer">
            <p>&copy; 2025 Ngangkot - Solusi Transportasi Anda. Hak Cipta Dilindungi.</p>
            <div class="footer-links">
                <a href="#">Tentang Kami</a> |
                <a href="#">Kebijakan Privasi</a> |
                <a href="#">Kontak</a>
            </div>
        </footer>
    </div>

<script>
    // Simple dropdown toggle for user menu
    const userAvatarContainer = document.querySelector('.user-avatar-container');
    if (userAvatarContainer) {
        userAvatarContainer.addEventListener('click', function() {
            this.classList.toggle('active');
        });
        // Close dropdown if clicked outside
        document.addEventListener('click', function(event) {
            if (!userAvatarContainer.contains(event.target)) {
                userAvatarContainer.classList.remove('active');
            }
        });
    }
</script>
</body>
</html>