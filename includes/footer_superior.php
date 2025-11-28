<?php
// File: includes/footer.php
?>
<style>
  /* Footer Styles */
  .footer {
    background-color: #1f2937;
    color: white;
    padding: 50px 20px 20px;
    margin-top: auto;
  }

  .footer-container {
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
    max-width: 1200px;
    margin: 0 auto;
    gap: 40px;
  }

  .footer-column {
    flex: 1;
    min-width: 250px;
  }

  .footer-column h3 {
    font-size: 18px;
    margin-bottom: 20px;
    font-weight: 600;
    position: relative;
    padding-bottom: 10px;
  }

  .footer-column h3::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 40px;
    height: 2px;
    background-color: #60a5fa;
  }

  .footer-column ul {
    list-style: none;
    padding: 0;
    margin: 0;
  }

  .footer-column ul li {
    margin-bottom: 12px;
  }

  .footer-column ul li a {
    color: #ddd;
    text-decoration: none;
    transition: all 0.3s ease;
    display: inline-block;
    font-size: 14px;
  }

  .footer-column ul li a:hover {
    color: #60a5fa;
    transform: translateX(5px);
  }

  .footer-column p {
    margin-bottom: 15px;
    font-size: 14px;
    color: #ddd;
    line-height: 1.6;
  }

  .footer-contact-item {
    display: flex;
    align-items: flex-start;
    margin-bottom: 15px;
  }

  .footer-contact-item i {
    margin-right: 10px;
    color: #60a5fa;
    margin-top: 3px;
  }

  .footer-bottom {
    text-align: center;
    padding-top: 30px;
    margin-top: 30px;
    border-top: 1px solid rgba(255, 255, 255, 0.1);
    font-size: 14px;
    color: #aaa;
  }

  @media (max-width: 768px) {
    .footer-container {
      flex-direction: column;
      gap: 30px;
    }
    
    .footer-column {
      min-width: 100%;
    }
  }
</style>

<footer class="footer">
  <div class="footer-container">
    <div class="footer-column">
      <h3>Tentang Superior</h3>
      <p>Superior adalah aplikasi approval surat pesanan barang dan jasa yang dirancang untuk meningkatkan efisiensi dan transparansi dalam proses pengadaan perusahaan.</p>
    </div>
    
    <div class="footer-column">
      <h3>Tautan Cepat</h3>
      <ul>
        <li><a href="../approval/superior.php"><i class="fas fa-chevron-right"></i> Beranda</a></li>
        <li><a href="hal_superior.php"><i class="fas fa-chevron-right"></i> Permintaan</a></li>
        <li><a href="#"><i class="fas fa-chevron-right"></i> Panduan Pengguna</a></li>
        <li><a href="#"><i class="fas fa-chevron-right"></i> FAQ</a></li>
      </ul>
    </div>
    
    <div class="footer-column">
      <h3>Kontak</h3>
      <div class="footer-contact-item">
        <i class="fas fa-map-marker-alt"></i>
        <div>Jl. Contoh No. 123, Palembang, Sumatera Selatan</div>
      </div>
      <div class="footer-contact-item">
        <i class="fas fa-phone"></i>
        <div>+62 711 123456</div>
      </div>
      <div class="footer-contact-item">
        <i class="fas fa-envelope"></i>
        <div>info@superior.example.com</div>
      </div>
    </div>
  </div>
  
  <div class="footer-bottom">
    <p>&copy; <?php echo date('Y'); ?> Superior. Hak Cipta Dilindungi.</p>
  </div>
</footer>