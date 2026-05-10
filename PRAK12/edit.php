<?php
session_start();
require 'koneksi.php';

// Proteksi: Hanya Admin yang bisa buka & harus ada ID di URL
if ($_SESSION['nama'] != 'admin' || !isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

$id = $_GET['id'];

// Ambil data lama
$stmt = $conn->prepare("SELECT nama FROM users WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if (isset($_POST['update'])) {
    $nama_baru = $_POST['nama'];
    $pass_baru = password_hash($_POST['password'], PASSWORD_BCRYPT); // Enkripsi ulang

    $upd = $conn->prepare("UPDATE users SET nama = ?, password = ? WHERE id = ?");
    $upd->bind_param("ssi", $nama_baru, $pass_baru, $id);
    
    if ($upd->execute()) {
        header("Location: dashboard.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head><title>Edit Data</title></head>
<body>
    <h2>Edit Data Pengguna</h2>
    <form method="POST">
        Nama Pengguna: <br>
        <input type="text" name="nama" value="<?php echo $user['nama']; ?>" required><br><br>
        Password Baru: <br>
        <input type="password" name="password" required><br><br>
        <button type="submit" name="update">Simpan Perubahan</button>
        <a href="dashboard.php">Batal</a>
    </form>
</body>
</html>