<?php
// File: includes/footer.php
?>
<footer class="footer">
    <div class="footer-container">
        <div class="footer-col">
            <h3>Ngekost</h3>
            <p>Platform terbaik untuk menemukan kos impianmu. Kami menyediakan layanan pencarian kos dengan pengalaman terbaik untuk perantau.</p>
            <div class="footer-social">
                <a href="#" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
                <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
                <a href="#" class="social-icon"><i class="fab fa-tiktok"></i></a>
            </div>
        </div>
        <div class="footer-col">
            <h3>Tautan Cepat</h3>
            <ul class="footer-links">
                <li><a href="index.php">Discover</a></li>
                <li><a href="categories.php">Categories</a></li>
                <li><a href="cities.php">Cities</a></li>
                <li><a href="find.php">Find Kos</a></li>
                <li><a href="my-bookings.php">My Bookings</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h3>Dukungan</h3>
            <ul class="footer-links">
                <li><a href="help-center.php">Pusat Bantuan</a></li>
                <li><a href="faq.php">FAQ</a></li>
                <li><a href="privacy-policy.php">Kebijakan Privasi</a></li>
                <li><a href="terms-conditions.php">Syarat & Ketentuan</a></li>
                <li><a href="contact.php">Hubungi Kami</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h3>Kontak</h3>
            <ul class="footer-links">
                <li><i class="fas fa-map-marker-alt"></i> Jl. Cokrominoto, Rt.07, Sungailiat</li>
                <li><i class="fas fa-phone"></i> +62 857 0987 5002</li>
                <li><i class="fas fa-envelope"></i> ngekost@gmail.com</li>
            </ul>
        </div>
    </div>
    <div class="footer-bottom">
        <p>&copy; <?php echo date('Y'); ?> Ngekost. All rights reserved.</p>
    </div>
</footer>

<style>
.footer {
    background-color: #000000ff;
    color: white;
    padding: 60px 0 30px;
    margin-top: 80px;
}

.footer-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 40px;
}

.footer-col h3 {
    font-size: 18px;
    font-weight: 600;
    margin-bottom: 20px;
    color: #FF801A;
}

.footer-links {
    list-style: none;
}

.footer-links li {
    margin-bottom: 12px;
}

.footer-links a {
    color: #ccc;
    text-decoration: none;
    transition: color 0.3s;
}

.footer-links a:hover {
    color: #FF801A;
}

.footer-social {
    display: flex;
    gap: 15px;
    margin-top: 20px;
}

.social-icon {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #333;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background 0.3s;
}

.social-icon:hover {
    background: #FF801A;
}

.footer-bottom {
    text-align: center;
    padding-top: 30px;
    margin-top: 40px;
    border-top: 1px solid #333;
    color: #999;
    font-size: 14px;
}

/* Responsive Style */
@media (max-width: 992px) {
    .footer-container {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 768px) {
    .footer-container {
        grid-template-columns: 1fr;
    }
}
</style>