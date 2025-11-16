<?php
require_once __DIR__ . '/../src/DB.php'; 
$pdo = DB::getConnection();    



$id = intval($_GET['id'] ?? 0);
$bh = $pdo->prepare("SELECT b.*, c.name as city_name FROM boarding_houses b LEFT JOIN cities c ON b.city_id=c.id WHERE b.id = ?");
$bh->execute([$id]); 
$house = $bh->fetch();
if(!$house) { 
    echo "Kos tidak ditemukan"; 
    exit; 
}

$bonus = $pdo->prepare("SELECT * FROM bonus WHERE boarding_house_id = ?");
$bonus->execute([$id]);
$bonuses = $bonus->fetchAll();

$rooms = $pdo->prepare("SELECT * FROM rooms WHERE boarding_house_id = ? AND is_available = 1");
$rooms->execute([$id]);
$roomsList = $rooms->fetchAll();

$testimonials = $pdo->prepare("SELECT * FROM testimonials WHERE boarding_house_id = ?");
$testimonials->execute([$id]);
$testimonialsList = $testimonials->fetchAll();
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
    <style>
        /* Main Content */
        .main-container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }
                        
        .form-submit {
            display: block;
            width: 100%;
            background: #FF801A;
            color: white;
            border: none;
            border-radius: 50px;
            padding: 15px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s;
            text-align: center;
        }
        
        .form-submit:hover {
            background: #e67210;
        } 
    </style>
</head>
<body>
    <div id="navbar-placeholder"></div>
    
    <?php include 'navbar&footer/navbar.php' ?>

    <div class="main-container">
        <section class="gallery-section">
            <div class="gallery-main">
                <img src="<?= !empty($house['thumbnail']) ? 'uploads/' . htmlspecialchars($house['thumbnail']) : 'https://images.unsplash.com/photo-1564013799919-ab600027ffc6?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1000&q=80' ?>" 
                     alt="<?= htmlspecialchars($house['name']) ?>" class="gallery-main-img">
                <div class="gallery-nav">
                    <a href="javascript:history.back()" class="gallery-nav-btn">
                        <i class="fas fa-arrow-left"></i>
                    </a>
                    <button class="gallery-nav-btn">
                        <i class="far fa-heart"></i>
                    </button>
                </div>
            </div>
        </section>

        <div class="details-content">
            <div class="main-details">
                <div class="property-header">
                    <div>
                        <h1 class="property-title"><?= htmlspecialchars($house['name']) ?></h1>
                        <p><?= htmlspecialchars($house['address']) ?></p>
                        
                        <div class="property-features">
                            <div class="feature-item">
                                <i class="fas fa-map-marker-alt feature-icon"></i>
                                <span class="feature-text"><?= htmlspecialchars($house['city_name']) ?></span>
                            </div>
                            <div class="feature-item">
                                <i class="fas fa-tag feature-icon"></i>
                                <span class="feature-text">Rp <?= number_format($house['price'], 0, ',', '.') ?> / bulan</span>
                            </div>
                            <div class="feature-item">
                                <i class="fas fa-bed feature-icon"></i>
                                <span class="feature-text"><?= count($roomsList) ?> Kamar Tersedia</span>
                            </div>
                        </div>
                    </div>
                    <div class="property-rating">
                        <div class="rating-stars">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                        </div>
                        <span class="rating-value">4/5</span>
                    </div>
                </div>

                <?php if (!empty($house['description'])): ?>
                <div class="property-description">
                    <h2 class="section-title">Tentang Kos</h2>
                    <p><?= htmlspecialchars($house['description']) ?></p>
                </div>
                <?php endif; ?>

                <div class="tabs-section">
                    <div class="tabs-header">
                        <button class="tab-btn active" data-tab="bonus">Fasilitas</button>
                        <button class="tab-btn" data-tab="rooms">Kamar Tersedia</button>
                        <?php if (!empty($testimonialsList)): ?>
                        <button class="tab-btn" data-tab="testimonials">Testimonial</button>
                        <?php endif; ?>
                    </div>

                    <div class="tab-content active" id="bonus">
                        <?php if (!empty($bonuses)): ?>
                        <div class="bonus-grid">
                            <?php foreach($bonuses as $b): ?>
                            <div class="bonus-item">
                                <div class="bonus-info">
                                    <h4><?= htmlspecialchars($b['name']) ?></h4>
                                    <p><?= htmlspecialchars($b['description']) ?></p>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <?php else: ?>
                        <p>Tidak ada fasilitas tambahan yang tercatat.</p>
                        <?php endif; ?>
                    </div>

                    <div class="tab-content" id="rooms">
                        <?php if (!empty($roomsList)): ?>
                        <div class="bonus-grid">
                            <?php foreach($roomsList as $r): ?>
                            <div class="bonus-item">
                                <div class="bonus-info">
                                    <h4><?= htmlspecialchars($r['name']) ?></h4>
                                    <p>Tipe: <?= htmlspecialchars($r['room_type']) ?> | Luas: <?= $r['square_feet'] ?> sqft</p>
                                    <p>Harga: Rp <?= number_format($r['price_per_month'], 0, ',', '.') ?> / bulan</p>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <?php else: ?>
                        <p>Tidak ada kamar yang tersedia saat ini.</p>
                        <?php endif; ?>
                    </div>

                    <?php if (!empty($testimonialsList)): ?>
                    <div class="tab-content" id="testimonials">
                        <?php foreach($testimonialsList as $t): ?>
                        <div class="testimonial-item">
                            <div class="testimonial-header">
                                <?php if (!empty($t['photo'])): ?>
                                <img src="uploads/<?= htmlspecialchars($t['photo']) ?>" alt="Testimonial" class="testimonial-avatar">
                                <?php else: ?>
                                <div class="testimonial-avatar" style="background-color: #e2e8f0; display: flex; align-items: center; justify-content: center;">
                                    <i class="fas fa-user" style="font-size: 24px; color: #718096;"></i>
                                </div>
                                <?php endif; ?>
                                <div>
                                    <h4 class="testimonial-name">Pengguna</h4>
                                    <p class="testimonial-date"><?= date('d F Y', strtotime($t['created_at'])) ?></p>
                                </div>
                            </div>
                            <p class="testimonial-text"><?= htmlspecialchars($t['content']) ?></p>
                            <div class="testimonial-rating">
                                <?php for ($i = 0; $i < 5; $i++): ?>
                                <i class="fas fa-star<?= $i < $t['rating'] ? '' : '-o' ?>"></i>
                                <?php endfor; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="sidebar">
                <div class="booking-form">
                    <h2 class="section-title">Pesan Sekarang</h2>
                    <form action="booking.php" method="post">
                        <input type="hidden" name="boarding_house_id" value="<?= $house['id'] ?>">
                        
                        <div class="form-group">
                            <label class="form-label">Pilih Kamar</label>
                            <select name="room_id" class="form-select" required>
                                <?php foreach($roomsList as $r): ?>
                                <option value="<?= $r['id'] ?>" data-price="<?= $r['price_per_month'] ?>">
                                    <?= htmlspecialchars($r['name']) ?> - Rp <?= number_format($r['price_per_month'], 0, ',', '.') ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Skema Pembayaran</label>
                            <select name="payment_method" class="form-select">
                                <option value="dp">DP (30%)</option>
                                <option value="full">Lunas</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="name" class="form-input" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-input" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Nomor Telepon</label>
                            <input type="text" name="phone" class="form-input" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Tanggal Mulai</label>
                            <input type="date" name="start_date" class="form-input" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Durasi (bulan)</label>
                            <input type="number" name="duration" class="form-input" min="1" value="1" required>
                        </div>

                        <button type="submit" class="form-submit">Booking & Bayar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <?php include 'navbar&footer/footer.php' ?>

    
    <script>
        document.querySelectorAll('.tab-btn').forEach(button => {
            button.addEventListener('click', () => {
                document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
                document.querySelectorAll('.tab-content').forEach(content => content.classList.remove('active'));
                
                button.classList.add('active');
                
                const tabId = button.getAttribute('data-tab');
                document.getElementById(tabId).classList.add('active');
            });
        });
    </script>
</body>
</html>