<?php
session_start();
require 'koneksi.php';

// Proteksi: Harus login. Kalau tidak, arahkan ke auth.php
if (!isset($_SESSION['nama'])) {
    header("Location: auth.php");
    exit();
}

// LOGIKA HAPUS (Khusus Admin)
if (isset($_GET['hapus']) && $_SESSION['nama'] == 'admin') {
    $id_hapus = $_GET['hapus'];
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $id_hapus);
    $stmt->execute();
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head><title>Dashboard</title></head>
<body>
    <h2>Selamat Datang, <?php echo $_SESSION['nama']; ?>!</h2>
    <a href="logout.php"><button>Logout</button></a>
    <hr>

    <?php if ($_SESSION['nama'] == 'admin') : ?>
        <h3>Menu Admin - Manajemen User</h3>
        <table border="1" cellpadding="10">
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Aksi</th>
            </tr>
            <?php
            $res = $conn->query("SELECT id, nama FROM users");
            while ($row = $res->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['nama']}</td>
                        <td>
                            <a href='edit.php?id={$row['id']}'>Edit</a> | 
                            <a href='dashboard.php?hapus={$row['id']}' onclick='return confirm(\"Yakin?\")'>Hapus</a>
                        </td>
                      </tr>";
            }
            ?>
        </table>
    <?php else : ?>
        <p>Halo User biasa, Anda tidak punya akses manajemen data.</p>
    <?php endif; ?>
</body>
</html>