<?php
require_once __DIR__ . '/../src/DB.php';
$pdo = DB::getConnection();

$cities = $pdo->query("SELECT id,name FROM cities")->fetchAll();
$categories = $pdo->query("SELECT id,name FROM categories")->fetchAll();

$where = [];
$params = [];

if(!empty($_GET['city'])) {
    $where[] = "b.city_id = ?";
    $params[] = $_GET['city'];
}

if(!empty($_GET['category'])) {
    $where[] = "b.category_id = ?";
    $params[] = $_GET['category'];
}

$sql = "SELECT b.*, c.name as city_name, 
               COUNT(r.id) as available_rooms 
        FROM boarding_houses b
        LEFT JOIN cities c ON b.city_id = c.id
        LEFT JOIN rooms r ON b.id = r.boarding_house_id AND r.is_available = 1
        GROUP BY b.id, c.name";

if($where) {
    $sql = "SELECT b.*, c.name as city_name, 
                   COUNT(r.id) as available_rooms 
            FROM boarding_houses b
            LEFT JOIN cities c ON b.city_id = c.id
            LEFT JOIN rooms r ON b.id = r.boarding_house_id AND r.is_available = 1
            WHERE " . implode(' AND ', $where) . "
            GROUP BY b.id, c.name";
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$houses = $stmt->fetchAll();

$cityCounts = $pdo->query("
    SELECT c.id, c.name, COUNT(b.id) as count 
    FROM cities c 
    LEFT JOIN boarding_houses b ON c.id = b.city_id 
    GROUP BY c.id
")->fetchAll();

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
    <title>Ngekost - Temukan Kos Terbaik</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="./css/styles.css" rel="stylesheet">    
</head>

<body>
    <div id="navbar-placeholder"></div>
    
    <?php include 'navbar&footer/navbar.php' ?>

    <section class="hero">
        <div class="hero-container">
            <div class="hero-content">
                <h1 class="hero-title">Temukan Kos Nyaman untuk Perantau</h1>
                <p class="hero-subtitle">Cari kos impianmu dengan mudah dan cepat. Lebih dari 10.000 kos tersedia di seluruh Indonesia.</p>
            </div>
            <div class="hero-image">
                <img src="https://images.unsplash.com/photo-1564013799919-ab600027ffc6?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1000&q=80" alt="Kos Nyaman" class="hero-img">
            </div>
        </div>
    </section>

    <div class="filter-section">
        <h2 class="filter-title">Filter Kos</h2>
        <form method="get" class="filter-form">
            <!-- // filter Kota -->
            <select name="city" class="filter-select" onchange="this.form.submit()">
                <option value=""> Semua Kota </option>
                <?php foreach($cities as $ct): ?>
                <option value="<?= $ct['id'] ?>"<?= (isset($_GET['city']) && $_GET['city'] == $ct['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($ct['name']) ?>
                </option>
                <?php endforeach; ?>
            </select>

            <!-- //filter Kategori -->
            <select name="category" class="filter-select" onchange="this.form.submit()">
                <option value=""> Semua Kategori </option>
                <?php foreach($categories as $cat): ?>
                <option value="<?= $cat['id'] ?>" <?= (isset($_GET['category']) && $_GET['category']==$cat['id'])?'selected':'' ?>>
                    <?= htmlspecialchars($cat['name']) ?>
                </option>
                <?php endforeach; ?>
            </select>
        </form>
    </div>

    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h2 class="section-title">Kos Populer</h2>
                <span class="view-all"><?= count($houses) ?> Hasil ditemukan</span>
            </div>
            <div class="kos-grid">
                <?php foreach($houses as $h): ?>
                <a href="room.php?id=<?= $h['id'] ?>" class="kos-card">
                    <img src="https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1000&q=80" alt="<?= htmlspecialchars($h['name']) ?>" class="kos-image">
                    <div class="kos-content">
                        <h3 class="kos-title"><?= htmlspecialchars($h['name']) ?></h3>
                        <div class="kos-details">
                            <div class="kos-detail">
                                <i class="fas fa-map-marker-alt"></i>
                                <span><?= htmlspecialchars($h['city_name']) ?></span>
                            </div>
                            <div class="kos-detail">
                                <i class="fas fa-bed"></i>
                                <span><?= $h['available_rooms'] ?> Kamar Tersedia</span>
                            </div>
                        </div>
                        <div class="kos-price">Rp <?= number_format($h['price'], 0, ',', '.') ?> <span class="price-period">/bulan</span></div>
                    </div>
                </a>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="section">
            <div class="section-header">
                <h2 class="section-title">Kategori Populer</h2>
                <a href="categories.php" class="view-all">
                    Lihat Semua <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            <div class="categories-grid">
                <?php foreach($categoryCounts as $cat): ?>
                <a href="categories.php?id=<?= $cat['id'] ?>" class="category-card">
                    <div class="category-icon">
                        <i class="fas fa-home"></i>
                    </div>
                    <h3 class="category-name"><?= htmlspecialchars($cat['name']) ?></h3>
                    <p class="category-count"><?= $cat['count'] ?> Kos</p>
                </a>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="cities-section">
            <div class="cities-container">
                <div class="section-header">
                    <h2 class="section-title">Jelajahi Berdasarkan Kota</h2>
                    <a href="cities.php" class="view-all">
                        Lihat Semua <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
                <div class="cities-grid">
                    <?php foreach($cityCounts as $city): ?>
                    <a href="cities.php?id=<?= $city['id'] ?>" class="city-card">
                        <img src="https://images.unsplash.com/photo-1551698618-1dfe5d97d256?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1000&q=80" alt="<?= htmlspecialchars($city['name']) ?>" class="city-image">
                        <div class="city-info">
                            <h3 class="city-name"><?= htmlspecialchars($city['name']) ?></h3>
                            <p class="city-count"><?= $city['count'] ?> Kos</p>
                        </div>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    </div>

    <?php include 'navbar&footer/footer.php' ?>

</body>
</html>