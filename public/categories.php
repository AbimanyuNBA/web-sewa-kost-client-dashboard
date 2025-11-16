<?php
require_once __DIR__ . '/../src/DB.php';
$pdo = DB::getConnection();

$category_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$error = null;
$category = null;
$houses = [];
$count = 0;
$page_title = "Semua Kategori";

if ($category_id > 0) {
    $category = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
    $category->execute([$category_id]);
    $category = $category->fetch(PDO::FETCH_ASSOC);

    if ($category) {
        $page_title = $category['name'];
        
        $sql = "SELECT b.*, c.name as city_name FROM boarding_houses b
                LEFT JOIN cities c ON b.city_id = c.id
                WHERE b.category_id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$category_id]);
        $houses = $stmt->fetchAll();

        $count = count($houses);
    } else {
        $error = "Kategori tidak ditemukan.";
    }
} else {
    $sql = "SELECT b.*, c.name as city_name, cat.name as category_name 
            FROM boarding_houses b
            LEFT JOIN cities c ON b.city_id = c.id
            LEFT JOIN categories cat ON b.category_id = cat.id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $houses = $stmt->fetchAll();
    $count = count($houses);
}

$all_categories = $pdo->query("SELECT * FROM categories")->fetchAll();

$categoryCounts = $pdo->query("
    SELECT cat.id, cat.name, COUNT(b.id) as count 
    FROM categories cat 
    LEFT JOIN boarding_houses b ON cat.id = b.category_id 
    GROUP BY cat.id
")->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KostanKu</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">   
    <link href="./css/styles.css" rel="stylesheet">    
    <style>
    </style>
</head>
</head>
<body>
    <?php include 'navbar&footer/navbar.php'; ?>

    <div class="main-content">
        <div class="categories-nav">
            <h3 class="categories-title">Semua Kategori</h3>
            <div class="categories-list">
                <a href="categories.php" class="category-link <?= ($category_id == 0) ? 'active' : '' ?>">
                    Semua Kategori
                </a>
                <?php foreach ($all_categories as $cat): ?>
                <a href="categories.php?id=<?= $cat['id'] ?>" class="category-link <?= ($cat['id'] == $category_id) ? 'active' : '' ?>">
                    <?= htmlspecialchars($cat['name']) ?>
                </a>
                <?php endforeach; ?>
            </div>
        </div>

        <?php if (isset($error)): ?>
            <div class="empty-state">
                <i class="fas fa-exclamation-circle"></i>
                <h3><?php echo $error; ?></h3>
                <p>Silakan pilih kategori dari daftar di atas.</p>
            </div>
        <?php else: ?>
            <div class="page-header">
                <div>
                    <h1 class="page-title"><?php echo $category_id > 0 ? 'Kos dalam ' . htmlspecialchars($category['name']) : 'Semua Kos'; ?></h1>
                    <p class="page-subtitle">Tersedia <?= $count ?> Kos</p>
                </div>
            </div>

            <?php if ($count > 0): ?>
            <div class="kos-grid">
                <?php foreach ($houses as $house): ?>
                <a href="room.php?id=<?= $house['id'] ?>" class="kos-card">
                    <img src="<?= !empty($house['thumbnail']) ? 'uploads/' . htmlspecialchars($house['thumbnail']) : 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1000&q=80' ?>" 
                         alt="<?= htmlspecialchars($house['name']) ?>" class="kos-image">
                    <div class="kos-content">
                        <h3 class="kos-title"><?= htmlspecialchars($house['name']) ?></h3>
                        <div class="kos-details">
                            <div class="kos-detail">
                                <i class="fas fa-map-marker-alt"></i>
                                <span><?= htmlspecialchars($house['city_name']) ?></span>
                            </div>
                            <div class="kos-detail">
                                <i class="fas fa-home"></i>
                                <span><?= htmlspecialchars($house['category_name'] ?? 'Kost') ?></span>
                            </div>
                        </div>
                        <div class="kos-price">Rp <?= number_format($house['price'], 0, ',', '.') ?> <span class="price-period">/bulan</span></div>
                    </div>
                </a>
                <?php endforeach; ?>
            </div>
            <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-home"></i>
                <h3>Tidak ada kos</h3>
                <p>Silakan pilih kategori lain untuk melihat daftar kos yang tersedia.</p>
                <a href="index.php" class="nav-btn">Kembali ke Beranda</a>
            </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>

    <?php include 'navbar&footer/footer.php' ?>

</body>
</html>