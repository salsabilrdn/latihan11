<?php
// profil.php
session_start(); // Mulai sesi

// Cek apakah pengguna sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php"); // Path diperbaiki
    exit();
}

include 'config/database.php'; // Sertakan file koneksi database utama

// Kelas Profil untuk menangani data pengguna dan keluhan
class Profil {
    private $conn; // Koneksi database
    private $userId; // ID pengguna yang login

    public function __construct($conn, $userId) {
        $this->conn = $conn; // Menyimpan koneksi database
        $this->userId = $userId; // Menyimpan ID pengguna
    }

    // Mengambil data pengguna berdasarkan ID
    public function getUserData() {
        $stmt = $this->conn->prepare("SELECT idpeng, namapeng, email_peng, pekerjaan_peng FROM pengguna WHERE idpeng = ?");
        $stmt->bind_param("s", $this->userId);
        $stmt->execute();
        $result = $stmt->get_result();
        $data = $result->fetch_assoc();
        $stmt->close();

        return [
            'idpeng' => htmlspecialchars($data['idpeng'] ?? 'Tidak ditemukan'),
            'namapeng' => htmlspecialchars($data['namapeng'] ?? 'Tidak ditemukan'),
            'email_peng' => htmlspecialchars($data['email_peng'] ?? 'Tidak ditemukan'),
            'pekerjaan_peng' => htmlspecialchars($data['pekerjaan_peng'] ?? 'Tidak ditemukan')
        ];
    }
}

$pageTitle = "Profil";

// Ambil data dari sesi
$idPengguna = $_SESSION['user_id'];

// Buat instance kelas Profil
$profil = new Profil($conn, $idPengguna);

// Ambil data profil pengguna dari database
$userData = $profil->getUserData();
$namaPengguna = $userData['namapeng'];
$emailPengguna = $userData['email_peng'];
$pekerjaanPengguna = $userData['pekerjaan_peng'];

$conn->close(); // Menutup koneksi database
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* CSS kustom untuk konsistensi kartu */
        .card {
            background-color: white;
            border-radius: 0.75rem;
            padding: 1.5rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            border: 1px solid #e2e8f0;
        }
        .icon-text-row {
            display: flex;
            align-items: center;
            margin-bottom: 0.5rem;
        }
        .icon-text-row svg {
            margin-right: 0.5rem;
            color: #6b7280;
        }
        .profile-header {
            background-color: #4C6EF5;
            color: white;
            padding: 2rem 1rem;
            border-radius: 0.75rem;
            text-align: center;
        }
        .profile-header h1 {
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }
        .profile-header p {
            font-size: 1rem;
            font-weight: 500;
        }
        .edit-profile-btn {
            background-color: #dbeafe;
            color: #2563eb;
            font-weight: 600;
            padding: 0.5rem 1rem;
            border-radius: 0.375rem;
            transition: background-color 0.2s ease-in-out;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
            border: 1px solid #bfdbfe;
        }
        .edit-profile-btn:hover {
            background-color: #bfdbfe;
        }
    </style>
</head>
<body class="bg-gradient-to-r from-blue-100 to-blue-50 min-h-screen font-sans">
    <header class="profile-header text-semi-bold">
        <h1>Profil Pengguna</h1>
        <p>Selamat datang, <?php echo $namaPengguna; ?>!</p>
    </header>

    <main class="max-w-4xl mx-auto p-4 space-y-6">
        <!-- Section: Profil -->
        <section class="card flex items-center justify-between p-6">
            <div class="flex items-center space-x-4">
                <div class="w-16 h-16 bg-gray-200 rounded-full flex items-center justify-center overflow-hidden">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-10 h-10 text-gray-600">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.982 18.725A7.488 7.488 0 0 0 12 15.75a7.488 7.488 0 0 0-5.982 2.975m11.963 0A8.966 8.966 0 0 1 12 20.25a8.966 8.966 0 0 1-5.982-2.275M15 9.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                    </svg>
                </div>
                <div>
                    <h2 class="text-2xl font-semibold text-gray-800"><?php echo $namaPengguna; ?></h2>
                    <p class="text-sm text-gray-900"><?php echo $emailPengguna; ?></p>
                    <p class="text-xs text-gray-900"><?php echo $pekerjaanPengguna; ?></p>
                </div>
            </div>
        </section>

        <!-- Section: Lapor Dinas dan Tips & FAQ -->
        <section class="card p-6">
            <h3 class="text-xl font-semibold text-gray-800">
                <a href="./lapor.php" class="text-blue-600 hover:underline">Lapor Dinas</a><br> <!-- Path diperbaiki -->
                <a href="./tips&faq.php" class="text-blue-600 hover:underline">Tips & FAQ</a> <!-- Path diperbaiki -->
            </h3>
        </section>

        <!-- Section: Seputar Ngangkot -->
        <section class="card p-6">
            <h3 class="text-xl font-semibold text-gray-800">Seputar Ngangkot</h3>
            <div class="space-y-6 mt-4">
                <!-- Ikon Kenali Ngangkot -->
                <div class="flex items-center space-x-3 hover:text-blue-600 transition duration-300">
                    <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center shadow-md">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 text-blue-600">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 5h18M3 10h18M3 15h18M3 20h18" />
                        </svg>
                    </div>
                    <p class="text-left text-xl font-medium">Kenali Ngangkot</p>
                </div>

                <!-- Ikon Syarat & Ketentuan -->
                <div class="flex items-center space-x-3 hover:text-blue-600 transition duration-300">
                    <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center shadow-md">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 text-blue-600">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 2v20M5 12h14" />
                        </svg>
                    </div>
                    <p class="text-left text-xl font-medium">Syarat & Ketentuan</p>
                </div>

                <!-- Ikon Kebijakan Privasi -->
                <div class="flex items-center space-x-3 hover:text-blue-600 transition duration-300">
                    <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center shadow-md">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 text-blue-600">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>
                    <p class="text-left text-xl font-medium">Kebijakan Privasi</p>
                </div>

                <!-- Ikon Ulasan -->
                <div class="flex items-center space-x-3 hover:text-blue-600 transition duration-300">
                    <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center shadow-md">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 text-blue-600">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 9l3 3-3 3" />
                        </svg>
                    </div>
                    <p class="text-left text-xl font-medium">Ulasan</p>
                </div>
            </div>
        </section>

        <!-- Section: Logout & Dashboard -->
        <section class="flex justify-center space-x-8 mt-8 mb-6">
            <a href="./index.php" class="px-8 py-3 bg-blue-600 hover:bg-blue-900 text-white font-semibold rounded-lg shadow-md transition duration-200 text-center">
                Dashboard
            </a>
            <a href="./logout.php" class="px-8 py-3 bg-blue-600 hover:bg-blue-800 text-white font-semibold rounded-lg shadow-md transition duration-200 text-center">
                Logout
            </a>
        </section>
    </main>
</body>
</html>
