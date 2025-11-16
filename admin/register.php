<?php
require_once __DIR__ . '/../src/Auth.php';
require_once __DIR__ . '/../src/DB.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Validasi dasar
    if (empty($name) || empty($email) || empty($password)) {
        $error = "Semua kolom harus diisi.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Format email tidak valid.";
    } else {
        try {
            $pdo = DB::getConnection();

            // Cek apakah email sudah terdaftar
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetchColumn() > 0) {
                $error = "Email ini sudah terdaftar. Silakan gunakan email lain.";
            } else {
                // Buat hash untuk password
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                $role = 'admin';

                // Masukkan data pengguna baru ke database
                $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
                $stmt->execute([$name, $email, $hashedPassword, $role]);

                $success = "Admin baru berhasil didaftarkan! Kamu bisa login sekarang.";
            }
        } catch (PDOException $e) {
            $error = "Terjadi kesalahan database: " . $e->getMessage();
        }
    }
}
?>
<!doctype html>
<html>
<head>
    <title>Pendaftaran Admin</title>
</head>
<body>
    <h2>Pendaftaran Admin Baru</h2>

    <?php if (!empty($success)): ?>
        <p style="color: green;"><?= htmlspecialchars($success) ?></p>
        <p><a href="login.php">Kembali ke halaman login</a></p>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
        <p style="color: red;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="post">
        <label>Nama: <input type="text" name="name" required></label><br>
        <label>Email: <input type="email" name="email" required></label><br>
        <label>Password: <input type="password" name="password" required></label><br>
        <button type="submit">Daftar Admin</button>
    </form>
</body>
</html>