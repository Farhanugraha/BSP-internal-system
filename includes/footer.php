<!-- footer.php - Standalone footer for PT. Bumi Sawindo Permai -->
<footer class="footer" id="kontak">
    <div class="footer-top">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-5">
                    <div class="footer-info">
                        <div class="footer-logo mb-4">
                            <img src="img/logo.png" alt="PT. BSP Logo" class="img-fluid" style="max-height: 70px;">
                        </div>
                        <h3 class="footer-title">PT. BUMI SAWINDO PERMAI</h3>
                        <p class="footer-description">
                            Kami adalah bagian dari PT Bukit Multi Investama (Anak Perusahaan PT Bukit Asam TBK) yang berkomitmen pada pengembangan bisnis agro yang berkelanjutan.
                        </p>
                        <div class="footer-social-links mt-4">
                            <a href="#" class="social-link facebook"><i class="fab fa-facebook-f"></i></a>
                            <a href="#" class="social-link twitter"><i class="fab fa-twitter"></i></a>
                            <a href="#" class="social-link instagram"><i class="fab fa-instagram"></i></a>
                            <a href="#" class="social-link linkedin"><i class="fab fa-linkedin-in"></i></a>
                            <a href="#" class="social-link youtube"><i class="fab fa-youtube"></i></a>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-2 col-md-6 mb-5">
                    <h3 class="footer-title">Link Cepat</h3>
                    <ul class="footer-links">
                        <li><a href="index.php"><i class="fas fa-chevron-right"></i> Beranda</a></li>
                        <li><a href="tentang.php"><i class="fas fa-chevron-right"></i> Tentang Kami</a></li>
                        <li><a href="#kontak"><i class="fas fa-chevron-right"></i> Kontak</a></li>
                        <li><a href="#" data-bs-toggle="modal" data-bs-target="#loginModal"><i class="fas fa-chevron-right"></i> Login</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-5">
                    <h3 class="footer-title">Halaman</h3>
                    <ul class="footer-links">
                        <li><a href="tentang.php#sejarah"><i class="fas fa-chevron-right"></i> Sejarah Perusahaan</a></li>
                        <li><a href="tentang.php#visi"><i class="fas fa-chevron-right"></i> Visi & Misi</a></li>
                        <li><a href="tentang.php#nilai"><i class="fas fa-chevron-right"></i> Nilai-Nilai Perusahaan</a></li>
                        <li><a href="tentang.php#bidang"><i class="fas fa-chevron-right"></i> Bidang Usaha</a></li>
                        <li><a href="tentang.php#struktur"><i class="fas fa-chevron-right"></i> Struktur Saham</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-5">
                    <h3 class="footer-title">Kontak Kami</h3>
                    <div class="footer-contact-info">
                        <div class="contact-item">
                            <div class="icon"><i class="fas fa-map-marker-alt"></i></div>
                            <div class="text">
                                <p> Jalan Lintas Sumatera,  Desa Penyandingan, 
                                Tanjung Agung,  Sumatera Selatan</p>
                            </div>
                        </div>
                        
                        <div class="contact-item">
                            <div class="icon"><i class="fas fa-phone-alt"></i></div>
                            <div class="text">
                                <p>(0711) 7445-788</p>
                            </div>
                        </div>
                        
                        <div class="contact-item">
                            <div class="icon"><i class="fas fa-envelope"></i></div>
                            <div class="text">
                                <p>info@bumisawindopermai.co.id</p>
                            </div>
                        </div>
                        
                        <div class="contact-item">
                            <div class="icon"><i class="fas fa-clock"></i></div>
                            <div class="text">
                                <p>Senin - Jumat: 07:00 - 16:00<br>Sabtu - minggu: Tutup</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="footer-bottom">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                    <p class="copyright">&copy; 2025 PT. BUMI SAWINDO PERMAI. Hak Cipta Dilindungi.</p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <div class="footer-bottom-links">
                        <a href="#">Kebijakan Privasi</a>
                        <a href="#">Syarat & Ketentuan</a>
                        <a href="#">Peta Situs</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Back to top button -->
    <a href="#" class="back-to-top" aria-label="Kembali ke atas"><i class="fas fa-arrow-up"></i></a>
</footer>

<!-- Footer Style -->
<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
    
    :root {
        --primary-color: #1f2744;
        --primary-light: #2c3760;
        --secondary-color: #28a745;
        --secondary-hover: #218838;
        --accent-color: #fdb913;
        --light-color: #f8f9fa;
        --dark-color: #343a40;
        --text-light: #f8f9fa;
        --text-dark: #212529;
        --gray-color: #6c757d;
        --border-color: rgba(255, 255, 255, 0.1);
        --body-font: 'Poppins', sans-serif;
    }
    
    .footer {
        font-family: var(--body-font);
        background-color: var(--primary-color);
        color: var(--text-light);
        position: relative;
        overflow: hidden;
    }
    
    .footer::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: url('img/footer-bg.png') no-repeat center center;
        background-size: cover;
        opacity: 0.03;
        z-index: 0;
    }
    
    .footer-top {
        position: relative;
        z-index: 1;
        padding: 5rem 0 3rem;
        background: linear-gradient(180deg, var(--primary-color) 0%, var(--primary-light) 100%);
    }
    
    .footer-middle {
        position: relative;
        z-index: 1;
        padding: 2rem 0;
        background-color: rgba(0, 0, 0, 0.15);
        border-top: 1px solid var(--border-color);
        border-bottom: 1px solid var(--border-color);
    }
    
    .footer-bottom {
        position: relative;
        z-index: 1;
        padding: 1.5rem 0;
        background-color: rgba(0, 0, 0, 0.25);
    }
    
    /* Footer Logo & Info */
    .footer-logo {
        background-color: rgba(255, 255, 255, 0.1);
        border-radius: 10px;
        padding: 15px;
        display: inline-block;
    }
    
    .footer-title {
        font-size: 1.3rem;
        font-weight: 700;
        margin-bottom: 1.25rem;
        position: relative;
        padding-bottom: 10px;
        color: var(--text-light);
    }
    
    .footer-title::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 50px;
        height: 3px;
        background-color: var(--secondary-color);
        border-radius: 5px;
    }
    
    .footer-description {
        color: rgba(255, 255, 255, 0.7);
        font-size: 0.95rem;
        line-height: 1.6;
        margin-bottom: 1.5rem;
    }
    
    /* Social Media Links */
    .footer-social-links {
        display: flex;
        gap: 10px;
    }
    
    .social-link {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background-color: rgba(255, 255, 255, 0.1);
        color: var(--text-light);
        font-size: 1rem;
        transition: all 0.3s ease;
    }
    
    .social-link:hover {
        transform: translateY(-3px);
        color: white;
    }
    
    .social-link.facebook:hover { background-color: #3b5998; }
    .social-link.twitter:hover { background-color: #1da1f2; }
    .social-link.instagram:hover { background-color: #e1306c; }
    .social-link.linkedin:hover { background-color: #0077b5; }
    .social-link.youtube:hover { background-color: #ff0000; }
    
    /* Footer Links */
    .footer-links {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    
    .footer-links li {
        padding: 8px 0;
        transition: all 0.3s ease;
    }
    
    .footer-links li:hover {
        padding-left: 5px;
    }
    
    .footer-links a {
        color: rgba(255, 255, 255, 0.7);
        text-decoration: none;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
    }
    
    .footer-links a i {
        font-size: 0.8rem;
        margin-right: 8px;
        color: var(--secondary-color);
        transition: all 0.3s ease;
    }
    
    .footer-links a:hover {
        color: var(--text-light);
    }
    
    .footer-links a:hover i {
        margin-right: 12px;
    }
    
    /* Contact Info */
    .contact-item {
        display: flex;
        margin-bottom: 1.25rem;
    }
    
    .contact-item .icon {
        width: 40px;
        height: 40px;
        background-color: rgba(40, 167, 69, 0.15);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 15px;
        color: var(--secondary-color);
        flex-shrink: 0;
    }
    
    .contact-item .text {
        flex-grow: 1;
    }
    
    .contact-item .text p {
        margin: 0;
        color: rgba(255, 255, 255, 0.7);
        font-size: 0.95rem;
        line-height: 1.5;
    }
    
    /* Newsletter */
    .newsletter {
        background-color: rgba(255, 255, 255, 0.05);
        padding: 20px;
        border-radius: 10px;
    }
    
    .newsletter h4 {
        color: var(--text-light);
        font-weight: 600;
        font-size: 1.1rem;
        margin-bottom: 10px;
    }
    
    .newsletter p {
        color: rgba(255, 255, 255, 0.7);
        font-size: 0.9rem;
        margin-bottom: 15px;
    }
    
    .newsletter-form .input-group {
        border-radius: 50px;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.1);
    }
    
    .newsletter-form .form-control {
        background-color: rgba(255, 255, 255, 0.1);
        border: none;
        padding: 12px 20px;
        font-size: 0.9rem;
        color: var(--text-light);
    }
    
    .newsletter-form .form-control::placeholder {
        color: rgba(255, 255, 255, 0.5);
    }
    
    .newsletter-form .form-control:focus {
        box-shadow: none;
        background-color: rgba(255, 255, 255, 0.15);
    }
    
    .newsletter-form .btn {
        background-color: var(--secondary-color);
        color: white;
        border: none;
        padding: 12px 20px;
        font-weight: 600;
        font-size: 0.9rem;
        transition: all 0.3s ease;
    }
    
    .newsletter-form .btn:hover {
        background-color: var(--secondary-hover);
    }
    
    /* App Buttons */
    .footer-app {
        background-color: rgba(255, 255, 255, 0.05);
        padding: 20px;
        border-radius: 10px;
        height: 100%;
    }
    
    .footer-app h4 {
        color: var(--text-light);
        font-weight: 600;
        font-size: 1.1rem;
        margin-bottom: 10px;
    }
    
    .footer-app p {
        color: rgba(255, 255, 255, 0.7);
        font-size: 0.9rem;
        margin-bottom: 15px;
    }
    
    .app-buttons {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }
    
    .app-btn {
        display: flex;
        align-items: center;
        background-color: rgba(255, 255, 255, 0.1);
        border-radius: 8px;
        padding: 8px 12px;
        text-decoration: none;
        color: var(--text-light);
        transition: all 0.3s ease;
        flex: 1;
        min-width: 140px;
    }
    
    .app-btn i {
        font-size: 1.8rem;
        margin-right: 8px;
    }
    
    .app-btn span {
        display: flex;
        flex-direction: column;
    }
    
    .app-btn small {
        font-size: 0.7rem;
        opacity: 0.8;
    }
    
    .app-btn:hover {
        background-color: rgba(255, 255, 255, 0.2);
        color: var(--text-light);
        transform: translateY(-3px);
    }
    
    /* Footer Bottom */
    .copyright {
        color: rgba(255, 255, 255, 0.6);
        font-size: 0.9rem;
        margin-bottom: 0;
    }
    
    .footer-bottom-links {
        display: flex;
        gap: 20px;
        flex-wrap: wrap;
        justify-content: flex-end;
    }
    
    .footer-bottom-links a {
        color: rgba(255, 255, 255, 0.6);
        font-size: 0.85rem;
        text-decoration: none;
        transition: all 0.3s ease;
    }
    
    .footer-bottom-links a:hover {
        color: var(--text-light);
    }
    
    /* Back to Top Button */
    .back-to-top {
        position: fixed;
        bottom: 30px;
        right: 30px;
        width: 44px;
        height: 44px;
        background-color: var(--secondary-color);
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        opacity: 0;
        visibility: hidden;
        z-index: 9999;
        box-shadow: 0 4px 15px rgba(40, 167, 69, 0.4);
        transition: all 0.3s ease;
    }
    
    .back-to-top.active {
        opacity: 1;
        visibility: visible;
    }
    
    .back-to-top:hover {
        background-color: var(--secondary-hover);
        transform: translateY(-5px);
        color: white;
    }
    
    /* Responsive Styles */
    @media (max-width: 992px) {
        .footer-top {
            padding: 4rem 0 2rem;
        }
    }
    
    @media (max-width: 768px) {
        .footer-title {
            font-size: 1.2rem;
        }
        
        .contact-item .icon {
            width: 35px;
            height: 35px;
        }
        
        .app-buttons {
            flex-direction: column;
        }
    }
    
    @media (max-width: 576px) {
        .footer-top {
            padding: 3rem 0 1rem;
        }
        
        .footer-middle {
            padding: 1.5rem 0;
        }
        
        .footer-bottom {
            padding: 1.25rem 0;
        }
        
        .footer-bottom-links {
            justify-content: center;
            margin-top: 10px;
        }
    }
</style>

<!-- Footer Script -->
<script>
    // Back to top button
    window.addEventListener('scroll', function() {
        const backToTop = document.querySelector('.back-to-top');
        if (window.scrollY > 300) {
            backToTop.classList.add('active');
        } else {
            backToTop.classList.remove('active');
        }
    });
    
    // Smooth scroll for back to top
    document.querySelector('.back-to-top').addEventListener('click', function(e) {
        e.preventDefault();
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
</script>