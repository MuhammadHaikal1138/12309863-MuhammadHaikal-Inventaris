<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/@mdi/font@7.0.96/css/materialdesignicons.min.css" rel="stylesheet">

<style>
    body {
        background: #e9eef5;
        font-family: 'Inter', sans-serif;
    }

    /* WRAPPER */
    .landing-wrapper {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 3rem 1rem;
        gap: 2rem;
        flex-wrap: wrap;
    }

    /* HERO LEFT */
    .hero-box {
        flex: 1;
        min-width: 280px;
        max-width: 500px;
        padding: 2rem;
    }

    .hero-box h1 {
        font-size: 2.5rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 1rem;
    }

    .hero-box p {
        color: #64748b;
        font-size: 1.05rem;
        margin-bottom: 1.5rem;
    }

    .hero-box .btn-primary {
        background-color: #2563eb;
        border: none;
        padding: 0.7rem 1.8rem;
        border-radius: 8px;
    }

    /* PANEL RIGHT */
    .panel-box {
        flex: 1;
        min-width: 280px;
        max-width: 550px;
        background: #ffffff;
        border-radius: 14px;
        padding: 2rem;
        border: 1px solid #dbe2ea;
    }

    /* CARDS (NO HOVER EFFECT) */
    .feature-card {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 1.2rem;
    }

    .feature-title {
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 0.3rem;
    }

    .feature-text {
        font-size: 0.9rem;
        color: #64748b;
    }

    /* FOOTER */
    .footer {
        text-align: center;
        padding: 1.5rem;
        color: #94a3b8;
        font-size: 0.9rem;
    }

    /* MODAL */
    .modal-content {
        border-radius: 12px;
        border: none;
    }

    .modal-header {
        background: #2563eb;
        color: white;
    }

    .modal-header .btn-close {
        filter: invert(1);
    }
</style>

<!-- LAYOUT -->
<div class="landing-wrapper">

    <!-- HERO LEFT -->
    <div class="hero-box">
        <h1>Inventaris System</h1>
        <p>
            Kelola data barang, laporan, dan peminjaman dengan lebih mudah dalam satu sistem terpusat.
        </p>

        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#loginModal">
            Login Sekarang
        </button>
    </div>

    <!-- RIGHT PANEL -->
    <div class="panel-box">

        <div class="mb-3">
            <h5 class="fw-semibold text-dark">Fitur Sistem</h5>
            <small class="text-muted">Semua yang kamu butuhkan ada di sini</small>
        </div>

        <div class="row g-3">

            <div class="col-12">
                <div class="feature-card">
                    <div class="feature-title">Kelola Barang</div>
                    <div class="feature-text">Tambah, edit, dan hapus data inventaris.</div>
                </div>
            </div>

            <div class="col-12">
                <div class="feature-card">
                    <div class="feature-title">Laporan Otomatis</div>
                    <div class="feature-text">Generate laporan Excel dengan cepat.</div>
                </div>
            </div>

            <div class="col-12">
                <div class="feature-card">
                    <div class="feature-title">User Management</div>
                    <div class="feature-text">Kelola admin, operator, dan hak akses.</div>
                </div>
            </div>

        </div>
    </div>

</div>

<!-- FOOTER -->
<div class="footer">
    &copy; 2026 InventarisApp
</div>

<!-- MODAL -->
<div class="modal fade" id="loginModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Login</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="mb-3">
                        <div class="input-group input-group-sm mb-3">
                            <span class="input-group-text" id="inputGroup-sizing-sm">Email</span>
                            <input type="email" name="email" class="form-control" aria-label="Sizing example input"
                                aria-describedby="inputGroup-sizing-sm">
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="input-group input-group-sm mb-3">
                            <span class="input-group-text" id="inputGroup-sizing-sm">Password</span>
                            <input type="password" name="password" class="form-control" aria-label="Sizing example input"
                                aria-describedby="inputGroup-sizing-sm">
                        </div>
                    </div>

                    <button class="btn btn-primary w-100">Login</button>
                </form>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>