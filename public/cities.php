<?php
require_once __DIR__ . '/../src/DB.php';
$pdo = DB::getConnection();

$city_id = $_GET['id'] ?? null;

if ($city_id) {
    $cityStmt = $pdo->prepare("SELECT name FROM cities WHERE id = ?");
    $cityStmt->execute([$city_id]);
    $city = $cityStmt->fetch();

    if (!$city) {
        header('Location: cities.php');
        exit;
    }

    $housesStmt = $pdo->prepare("
        SELECT b.*, c.name as city_name 
        FROM boarding_houses b
        LEFT JOIN cities c ON b.city_id = c.id
        WHERE b.city_id = ?
    ");
    $housesStmt->execute([$city_id]);
    $houses = $housesStmt->fetchAll();

    $house_count = count($houses);

    $rating = 4;
} else {
    $cityCounts = $pdo->query("
        SELECT c.id, c.name, COUNT(b.id) as count 
        FROM cities c 
        LEFT JOIN boarding_houses b ON c.id = b.city_id 
        GROUP BY c.id
    ")->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NgeKos</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="./css/styles.css" rel="stylesheet">
</head>
<body>
    <?php include 'navbar&footer/navbar.php' ?>

    <div class="main-content">
        <?php if ($city_id && $city): ?>
            <div class="page-header">
                <div class="city-info">
                    <h1><?= htmlspecialchars($city['name']) ?> City</h1>
                    <p>Tersedia <?= $house_count ?> Kos</p>
                </div>
                <div class="rating-badge">
                    <i class="fas fa-star"></i>
                    <p><?= $rating ?>/5</p>
                </div>
            </div>
            
            <div class="kos-grid">
                <?php foreach($houses as $h): ?>
                    <a href="room.php?id=<?= $h['id'] ?>" class="kos-card">
                        <img src="https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1000&q=80" alt="<?= htmlspecialchars($h['name']) ?>" class="kos-image">
                        <div class="kos-content">
                            <h3 class="kos-title"><?= htmlspecialchars($h['name']) ?></h3>
                            <div class="divider"></div>
                            <div class="kos-details">
                                <div class="kos-detail">
                                <i class="fas fa-map-marker-alt"></i>
                                <span><?= htmlspecialchars($h['city_name']) ?></span>
                                </div>
                                <div class="kos-detail">
                                <i class="fa-solid fa-bed"></i>                                    
                                <span>Tersedia Kamar</span>
                                </div>
                            </div>
                            <div class="divider"></div>
                            <div class="kos-price">Rp <?= number_format($h['price'], 0, ',', '.') ?> <span class="price-period">/bulan</span></div>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <section class="cities-section">
                <div class="cities-container">
                    <div class="section-header">
                        <h2 class="section-title">Jelajahi Berdasarkan Kota</h2>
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
        <?php endif; ?>
    </div>

    <?php include 'navbar&footer/footer.php' ?>

</body>
</html>