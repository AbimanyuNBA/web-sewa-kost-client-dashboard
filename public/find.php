<?php
require_once __DIR__ . '/../src/DB.php';
$pdo = DB::getConnection();

$cities = $pdo->query("SELECT id, name FROM cities")->fetchAll();
$categories = $pdo->query("SELECT id, name FROM categories")->fetchAll();

$where = [];
$params = [];
$search_performed = false;

if(!empty($_GET['name'])) { 
    $where[] = "b.name LIKE ?"; 
    $params[] = '%' . $_GET['name'] . '%'; 
    $search_performed = true;
}

if(!empty($_GET['city'])) { 
    $where[] = "b.city_id = ?"; 
    $params[] = $_GET['city']; 
    $search_performed = true;
}

if(!empty($_GET['category'])) { 
    $where[] = "b.category_id = ?"; 
    $params[] = $_GET['category']; 
    $search_performed = true;
}

$sql = "SELECT b.*, c.name as city_name, cat.name as category_name 
        FROM boarding_houses b
        LEFT JOIN cities c ON b.city_id = c.id
        LEFT JOIN categories cat ON b.category_id = cat.id";
        
if($where) {
    $sql .= " WHERE " . implode(' AND ', $where);
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$houses = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cari Kos - NgeKos</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="./css/styles.css" rel="stylesheet">    
    <style>
     
        .search-section {
            max-width: 800px;
            margin: 0 auto 80px;
            padding: 0 20px;
        }
        
        .search-card {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }
        
        .form-title {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 30px;
            text-align: center;
            color: #1a202c;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #4a5568;
        }
        
        .input-group {
            position: relative;
            display: flex;
            align-items: center;
        }
        
        .input-icon {
            position: absolute;
            left: 15px;
            color: #718096;
            font-size: 18px;
        }
        
        .form-input, .form-select {
            width: 100%;
            padding: 15px 15px 15px 50px;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            font-size: 16px;
            transition: border-color 0.3s;
            background-color: #f8fafc;
        }
        
        .form-input:focus, .form-select:focus {
            outline: none;
            border-color: #FF801A;
            background-color: white;
        }
        
        .submit-btn {
            width: 100%;
            background: #FF801A;
            color: white;
            border: none;
            border-radius: 12px;
            padding: 16px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s;
            margin-top: 10px;
        }
        
        .submit-btn:hover {
            background: #e67210;
        }
        
        /* Features Section */
        .features-section {
            max-width: 1200px;
            margin: 0 auto 80px;
            padding: 0 20px;
        }
        
        .section-title {
            font-size: 32px;
            font-weight: 700;
            text-align: center;
            margin-bottom: 50px;
            color: #1a202c;
        }
        
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }
        
        .feature-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s, box-shadow 0.3s;
        }
        
        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }
        
        .feature-icon {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            background: #F2F9E6;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 28px;
            color: #91BF77;
        }
        
        .feature-title {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 15px;
        }
        
        .feature-description {
            color: #718096;
            line-height: 1.7;
        }
        
        /* Results Section */
        .results-section {
            max-width: 1200px;
            margin: 0 auto 80px;
            padding: 0 20px;
        }
        
        .results-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        
        .results-count {
            color: #718096;
            font-size: 18px;
        }
        
        .kos-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 30px;
        }
        
        .kos-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s, box-shadow 0.3s;
        }
        
        .kos-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }
        
        .kos-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        
        .kos-content {
            padding: 20px;
        }
        
        .kos-title {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 15px;
            line-height: 1.4;
        }
        
        .kos-details {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-bottom: 15px;
        }
        
        .kos-detail {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #718096;
            font-size: 14px;
        }
        
        .kos-price {
            font-size: 20px;
            font-weight: 700;
            color: #FF801A;
            margin-top: 15px;
        }
        
        .price-period {
            font-size: 14px;
            color: #718096;
            font-weight: 400;
        }
        
        /* No Results */
        .no-results {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }
        
        .no-results-icon {
            font-size: 64px;
            color: #e2e8f0;
            margin-bottom: 20px;
        }
        
        .no-results-title {
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 10px;
            color: #4a5568;
        }
        
        .no-results-text {
            color: #718096;
            margin-bottom: 30px;
        }

        
    </style>
</head>
<body>

    <?php include 'navbar&footer/navbar.php' ?>

    <section class="hero">
        <div class="hero-container">
            <h1 class="hero-title">Cari Kos Impianmu dengan Mudah</h1>
            <p class="hero-subtitle">Temukan kos terbaik berdasarkan preferensi dan kebutuhanmu dengan fitur pencarian canggih kami</p>
        </div>
    </section>

    <section class="search-section">
        <div class="search-card">
            <h2 class="form-title">Cari Kos Sesuai Kebutuhanmu</h2>
            <form method="get" action="">
                <div class="form-group">
                    <label for="name" class="form-label">Nama Kos</label>
                    <div class="input-group">
                        <i class="fas fa-search input-icon"></i>
                        <input type="text" id="name" name="name" class="form-input" placeholder="Ketik nama kos yang dicari" value="<?= htmlspecialchars($_GET['name'] ?? '') ?>">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="city" class="form-label">Pilih Kota</label>
                    <div class="input-group">
                        <i class="fas fa-map-marker-alt input-icon"></i>
                        <select id="city" name="city" class="form-select">
                            <option value="" hidden>Pilih kota</option>
                            <?php foreach($cities as $city): ?>
                                <option value="<?= $city['id'] ?>" <?= (isset($_GET['city']) && $_GET['city'] == $city['id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($city['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="category" class="form-label">Pilih Kategori</label>
                    <div class="input-group">
                        <i class="fas fa-building input-icon"></i>
                        <select id="category" name="category" class="form-select">
                            <option value="" hidden>Pilih kategori</option>
                            <?php foreach($categories as $category): ?>
                                <option value="<?= $category['id'] ?>" <?= (isset($_GET['category']) && $_GET['category'] == $category['id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($category['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                
                <button type="submit" class="submit-btn">Jelajahi Sekarang</button>
            </form>
        </div>
    </section>

    <?php if($search_performed): ?>
    <section class="results-section">
        <div class="results-header">
            <h2 class="section-title">Hasil Pencarian</h2>
            <div class="results-count"><?= count($houses) ?> hasil ditemukan</div>
        </div>
        
        <?php if(count($houses) > 0): ?>
            <div class="kos-grid">
                <?php 
                $unsplash_images = [
                    'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1000&q=80',
                    'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1000&q=80',
                    'https://images.unsplash.com/photo-1574362848149-11496d93a7c7?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1000&q=80',
                    'https://images.unsplash.com/photo-1564013799919-ab600027ffc6?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1000&q=80'
                ];
                ?>
                <?php foreach($houses as $index => $h): 
                    $image_index = $index % count($unsplash_images);
                    $image_url = $unsplash_images[$image_index];
                ?>
                <a href="room.php?id=<?= $h['id'] ?>" class="kos-card">
                    <img src="<?= $image_url ?>" alt="<?= htmlspecialchars($h['name']) ?>" class="kos-image">
                    <div class="kos-content">
                        <h3 class="kos-title"><?= htmlspecialchars($h['name']) ?></h3>
                        <div class="kos-details">
                            <div class="kos-detail">
                                <i class="fas fa-map-marker-alt"></i>
                                <span><?= htmlspecialchars($h['city_name']) ?></span>
                            </div>
                            <div class="kos-detail">
                                <i class="fas fa-building"></i>
                                <span><?= htmlspecialchars($h['category_name']) ?></span>
                            </div>
                            <div class="kos-detail">
                                <i class="fas fa-bed"></i>
                                <span><?= $h['room_count'] ?? 0 ?> Kamar Tersedia</span>
                            </div>
                        </div>
                        <div class="kos-price">Rp <?= number_format($h['price'], 0, ',', '.') ?> <span class="price-period">/bulan</span></div>
                    </div>
                </a>
                <?php endforeach; ?>
            </div>
            <!-- kalo ga ada -->
        <?php else: ?>
            <div class="no-results">
                <div class="no-results-icon">
                    <i class="fas fa-search"></i>
                </div>
                <h3 class="no-results-title">Tidak ada hasil ditemukan</h3>
                <p class="no-results-text">Coba ubah kriteria pencarian Anda atau lihat semua kos yang tersedia.</p>
                <a href="categories.php" class="submit-btn" style="display: inline-block; width: auto; padding: 12px 30px;">Lihat Semua Kos</a>
            </div>
        <?php endif; ?>
    </section>
    <?php endif; ?>

    <section class="features-section">
        <h2 class="section-title">Mengapa Memilih NgeKos?</h2>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-search"></i>
                </div>
                <h3 class="feature-title">Pencarian Mudah</h3>
                <p class="feature-description">Temukan kos impianmu dengan filter pencarian yang lengkap dan mudah digunakan.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h3 class="feature-title">Terjamin Keamanannya</h3>
                <p class="feature-description">Semua kos telah melalui proses verifikasi untuk memastikan keamanan dan kenyamananmu.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-tag"></i>
                </div>
                <h3 class="feature-title">Harga Terjangkau</h3>
                <p class="feature-description">Dapatkan kos dengan harga terbaik dan berbagai pilihan yang sesuai dengan budgetmu.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
                <h3 class="feature-title">Lokasi Strategis</h3>
                <p class="feature-description">Temukan kos di lokasi strategis dekat kampus, perkantoran, dan fasilitas umum.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-star"></i>
                </div>
                <h3 class="feature-title">Berkualitas Tinggi</h3>
                <p class="feature-description">Hanya menampilkan kos dengan rating dan ulasan terbaik dari penghuni sebelumnya.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-headset"></i>
                </div>
                <h3 class="feature-title">Dukungan 24/7</h3>
                <p class="feature-description">Tim customer service kami siap membantu kamu kapan saja selama 24 jam.</p>
            </div>
        </div>
    </section>

    <?php include 'navbar&footer/footer.php'; ?>


</body>
</html>