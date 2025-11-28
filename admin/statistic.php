<!-- Main Content Area -->
<div class="container main-content">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h2 class="card-title">Dashboard Admin</h2>
                    <p class="card-text">Selamat datang di Panel Admin PT. Bumi Sawindo Permai. Dari sini Anda dapat mengelola pengguna, melihat rekap data, dan mengatur sistem approval.</p>
                </div>
            </div>
        </div>
    </div>


<!-- Statistics Row -->
<div class="row">
        <div class="col-md-3 mb-4">
            <div class="card shadow-sm h-100 bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title mb-0">Total Pengguna</h6>
                            <h2 class="mt-3 mb-0">128</h2>
                        </div>
                        <div>
                            <i class="fas fa-users fa-3x opacity-50"></i>
                        </div>
                    </div>
                    <p class="card-text mt-3 mb-0"><i class="fas fa-arrow-up me-1"></i> 12% bulan ini</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card shadow-sm h-100 bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title mb-0">Dokumen Disetujui</h6>
                            <h2 class="mt-3 mb-0">87</h2>
                        </div>
                        <div>
                            <i class="fas fa-check-circle fa-3x opacity-50"></i>
                        </div>
                    </div>
                    <p class="card-text mt-3 mb-0"><i class="fas fa-arrow-up me-1"></i> 8% bulan ini</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card shadow-sm h-100 bg-warning text-dark">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title mb-0">Dokumen Pending</h6>
                            <h2 class="mt-3 mb-0">34</h2>
                        </div>
                        <div>
                            <i class="fas fa-clock fa-3x opacity-50"></i>
                        </div>
                    </div>
                    <p class="card-text mt-3 mb-0"><i class="fas fa-arrow-down me-1"></i> 5% bulan ini</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card shadow-sm h-100 bg-danger text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title mb-0">Dokumen Ditolak</h6>
                            <h2 class="mt-3 mb-0">12</h2>
                        </div>
                        <div>
                            <i class="fas fa-times-circle fa-3x opacity-50"></i>
                        </div>
                    </div>
                    <p class="card-text mt-3 mb-0"><i class="fas fa-arrow-down me-1"></i> 2% bulan ini</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Users and Activities -->
    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white">
                    <h5 class="card-title mb-0">Pengguna Terbaru</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Nama</th>
                                    <th>Peran</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Budi Santoso</td>
                                    <td>User</td>
                                    <td><span class="badge bg-success">Aktif</span></td>
                                    <td><a href="#" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></a></td>
                                </tr>
                                <tr>
                                    <td>Dewi Putri</td>
                                    <td>Procurement</td>
                                    <td><span class="badge bg-success">Aktif</span></td>
                                    <td><a href="#" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></a></td>
                                </tr>
                                <tr>
                                    <td>Ahmad Fadli</td>
                                    <td>Warehouse</td>
                                    <td><span class="badge bg-warning">Pending</span></td>
                                    <td><a href="#" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></a></td>
                                </tr>
                                <tr>
                                    <td>Santi Wijaya</td>
                                    <td>Superior</td>
                                    <td><span class="badge bg-success">Aktif</span></td>
                                    <td><a href="#" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></a></td>
                                </tr>
                                <tr>
                                    <td>Rudi Hartono</td>
                                    <td>General</td>
                                    <td><span class="badge bg-danger">Nonaktif</span></td>
                                    <td><a href="#" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></a></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer bg-white">
                    <a href="daftar_user.php" class="btn btn-sm btn-primary">Lihat Semua Pengguna</a>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white">
                    <h5 class="card-title mb-0">Aktivitas Terbaru</h5>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        <div class="d-flex mb-3">
                            <div class="flex-shrink-0 me-3">
                                <div class="bg-primary text-white rounded-circle p-2" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                                    <i class="fas fa-file-alt"></i>
                                </div>
                            </div>
                            <div>
                                <p class="mb-0 fw-medium">Dokumen #SPB-2025-115 disetujui oleh Santi Wijaya</p>
                                <small class="text-muted">10 menit yang lalu</small>
                            </div>
                        </div>
                        <div class="d-flex mb-3">
                            <div class="flex-shrink-0 me-3">
                                <div class="bg-warning text-dark rounded-circle p-2" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                                    <i class="fas fa-user-plus"></i>
                                </div>
                            </div>
                            <div>
                                <p class="mb-0 fw-medium">Ahmad Fadli terdaftar sebagai pengguna baru</p>
                                <small class="text-muted">45 menit yang lalu</small>
                            </div>
                        </div>
                        <div class="d-flex mb-3">
                            <div class="flex-shrink-0 me-3">
                                <div class="bg-danger text-white rounded-circle p-2" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                                    <i class="fas fa-times-circle"></i>
                                </div>
                            </div>
                            <div>
                                <p class="mb-0 fw-medium">Dokumen #SPB-2025-112 ditolak oleh Dewi Putri</p>
                                <small class="text-muted">1 jam yang lalu</small>
                            </div>
                        </div>
                        <div class="d-flex mb-3">
                            <div class="flex-shrink-0 me-3">
                                <div class="bg-success text-white rounded-circle p-2" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                            </div>
                            <div>
                                <p class="mb-0 fw-medium">Dokumen #SPB-2025-111 disetujui oleh Rudi Hartono</p>
                                <small class="text-muted">2 jam yang lalu</small>
                            </div>
                        </div>
                        <div class="d-flex mb-0">
                            <div class="flex-shrink-0 me-3">
                                <div class="bg-info text-white rounded-circle p-2" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                                    <i class="fas fa-sync"></i>
                                </div>
                            </div>
                            <div>
                                <p class="mb-0 fw-medium">Sistem backup otomatis berhasil dijalankan</p>
                                <small class="text-muted">3 jam yang lalu</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-white">
                    <a href="log_aktivitas.php" class="btn btn-sm btn-primary">Lihat Semua Aktivitas</a>
                </div>
            </div>
        </div>
    </div>
</div>
