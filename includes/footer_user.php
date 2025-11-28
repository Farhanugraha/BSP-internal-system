<!-- footer.php -->
<style>
    /* Footer Styles */
    .footer-dashboard {
        background-color: var(--primary-color);
        color: var(--text-light);
        padding: 3rem 0 1.5rem;
        margin-top: 3rem;
    }

    .footer-title {
        font-weight: 600;
        margin-bottom: 1.5rem;
        position: relative;
        padding-bottom: 0.5rem;
    }

    .footer-title:after {
        content: '';
        position: absolute;
        width: 50px;
        height: 2px;
        background-color: var(--secondary-color);
        bottom: 0;
        left: 0;
    }

    .footer-links {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .footer-links li {
        margin-bottom: 0.75rem;
    }

    .footer-links a {
        color: var(--text-light);
        text-decoration: none;
        transition: all 0.3s ease;
        position: relative;
    }

    .footer-links a:before {
        content: '›';
        margin-right: 0.5rem;
        color: var(--secondary-color);
    }

    .footer-links a:hover {
        color: var(--secondary-color);
        padding-left: 5px;
    }

    .footer-bottom {
        border-top: 1px solid rgba(255, 255, 255, 0.1);
        padding-top: 1.5rem;
        margin-top: 2rem;
        text-align: center;
    }
</style>
<footer class="footer-dashboard">
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4">
                <h4 class="footer-title">Tentang Kami</h4>
                <p>PT. Bumi Sawindo Permai - Sistem Approval Pesanan Barang dan Jasa</p>
            </div>
            <div class="col-md-4 mb-4">
                <h4 class="footer-title">Kontak</h4>
                <ul class="footer-links">
                    <li><a href="#">Email: info@bumisawindo.com</a></li>
                    <li><a href="#">Telepon: (021) 1234 5678</a></li>
                </ul>
            </div>
            <div class="col-md-4 mb-4">
                <h4 class="footer-title">Navigasi</h4>
                <ul class="footer-links">
                    <li><a href="dashboarduser.php">Dashboard</a></li>
                    <li><a href="request_form.php">Dokumen</a></li>
                    <li><a href="request_status.php">Approval</a></li>
                    <li><a href="status.php">Status</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2024 PT. Bumi Sawindo Permai. All Rights Reserved.</p>
        </div>
    </div>
</footer>