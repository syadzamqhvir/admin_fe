@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    <!-- Page Header -->
    <div class="page-header mb-4">
        <div class="row align-items-center">
            <div class="col">
                <h1 class="page-title">Data Promo Merchant</h1>
                <p class="page-subtitle">Manajemen promo dan diskon dari merchant</p>
            </div>
            <div class="col-auto">
                <button class="btn btn-primary">
                    <i class="fas fa-download me-2"></i>Export Data
                </button>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="stats-card">
                <div class="stats-icon bg-primary bg-opacity-10 text-primary">
                    <i class="fas fa-percentage"></i>
                </div>
                <div class="stats-value">24</div>
                <div class="stats-label">Total Promo</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <div class="stats-icon bg-warning bg-opacity-10 text-warning">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stats-value">8</div>
                <div class="stats-label">Menunggu Approval</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <div class="stats-icon bg-success bg-opacity-10 text-success">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stats-value">12</div>
                <div class="stats-label">Telah Disetujui</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <div class="stats-icon bg-info bg-opacity-10 text-info">
                    <i class="fas fa-edit"></i>
                </div>
                <div class="stats-value">4</div>
                <div class="stats-label">Perlu Review Edit</div>
            </div>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="card border-0 rounded-4 shadow-sm mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-semibold">Status Promo</label>
                    <select class="form-select">
                        <option value="">Semua Status</option>
                        <option value="pending">Menunggu Approval</option>
                        <option value="approved">Telah Disetujui</option>
                        <option value="edit">Perlu Review Edit</option>
                        <option value="delete">Permintaan Hapus</option>
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-semibold">Kategori</label>
                    <select class="form-select">
                        <option value="">Semua Kategori</option>
                        <option value="food">Makanan & Minuman</option>
                        <option value="retail">Retail</option>
                        <option value="service">Jasa</option>
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-semibold">Tanggal Mulai</label>
                    <input type="date" class="form-control">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-semibold">Tanggal Berakhir</label>
                    <input type="date" class="form-control">
                </div>
            </div>
            <div class="d-flex justify-content-end">
                <button class="btn btn-outline-secondary me-2">
                    <i class="fas fa-times me-2"></i>Reset
                </button>
                <button class="btn btn-primary">
                    <i class="fas fa-filter me-2"></i>Terapkan Filter
                </button>
            </div>
        </div>
    </div>

    <!-- Table Controls -->
    <div class="table-controls mb-4">
        <div class="row align-items-center">
            <div class="col-md-6 mb-3 mb-md-0">
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" class="form-control" placeholder="Cari promo...">
                </div>
            </div>
            <div class="col-md-6 d-flex justify-content-md-end">
                <div class="btn-group me-2">
                    <button class="filter-btn">
                        <i class="fas fa-filter me-2"></i>Filter
                    </button>
                    <button class="filter-btn">
                        <i class="fas fa-sort me-2"></i>Sort
                    </button>
                </div>
                <button class="btn btn-outline-primary">
                    <i class="fas fa-sync-alt"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Promo Table -->
    <div class="table-responsive">
        <table class="table promo-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Judul Promo</th>
                    <th>Merchant</th>
                    <th>Diskon</th>
                    <th>Periode</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="promo-icon bg-primary bg-opacity-10 text-primary rounded-3 p-2 me-3">
                                <i class="fas fa-utensils"></i>
                            </div>
                            <div>
                                <div class="fw-semibold">Diskon 50% Nasi Goreng</div>
                                <small class="text-muted">Min. pembelian Rp 50.000</small>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex align-items-center">
                            <img src="https://ui-avatars.com/api/?name=Warung+Makan+Sederhana&background=4361ee&color=fff" class="user-avatar me-2" alt="Warung Makan Sederhana" style="width: 30px; height: 30px;">
                            <span>Warung Makan Sederhana</span>
                        </div>
                    </td>
                    <td>
                        <span class="badge bg-danger">50%</span>
                    </td>
                    <td>
                        <div class="text-center">
                            <div class="fw-semibold">1 Agu - 31 Agu 2023</div>
                            <small class="text-muted">30 hari</small>
                        </div>
                    </td>
                    <td>
                        <span class="status-badge bg-warning bg-opacity-15 text-warning border border-warning">
                            <i class="fas fa-clock me-1"></i>Menunggu Approve
                        </span>
                    </td>
                    <td>
                        <div class="d-flex gap-2">
                            <button class="btn btn-action btn-success btn-sm">
                                <i class="fas fa-check me-1"></i>Approve
                            </button>
                            <button class="btn btn-action btn-danger btn-sm">
                                <i class="fas fa-times me-1"></i>Reject
                            </button>
                            <button class="btn btn-action btn-primary btn-sm">
                                <i class="fas fa-eye me-1"></i>Detail
                            </button>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="promo-icon bg-info bg-opacity-10 text-info rounded-3 p-2 me-3">
                                <i class="fas fa-coffee"></i>
                            </div>
                            <div>
                                <div class="fw-semibold">Buy 1 Get 1 Kopi</div>
                                <small class="text-muted">Untuk semua varian</small>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex align-items-center">
                            <img src="https://ui-avatars.com/api/?name=Kopi+Senja&background=3a0ca3&color=fff" class="user-avatar me-2" alt="Kopi Senja" style="width: 30px; height: 30px;">
                            <span>Kopi Senja</span>
                        </div>
                    </td>
                    <td>
                        <span class="badge bg-success">B1G1</span>
                    </td>
                    <td>
                        <div class="text-center">
                            <div class="fw-semibold">15 Agu - 30 Agu 2023</div>
                            <small class="text-muted">15 hari</small>
                        </div>
                    </td>
                    <td>
                        <span class="status-badge bg-info bg-opacity-15 text-info border border-info">
                            <i class="fas fa-edit me-1"></i>Menunggu Approve Edit
                        </span>
                    </td>
                    <td>
                        <div class="d-flex gap-2">
                            <button class="btn btn-action btn-success btn-sm">
                                <i class="fas fa-check me-1"></i>Approve
                            </button>
                            <button class="btn btn-action btn-danger btn-sm">
                                <i class="fas fa-times me-1"></i>Reject
                            </button>
                            <button class="btn btn-action btn-primary btn-sm">
                                <i class="fas fa-eye me-1"></i>Detail
                            </button>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>3</td>
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="promo-icon bg-danger bg-opacity-10 text-danger rounded-3 p-2 me-3">
                                <i class="fas fa-tag"></i>
                            </div>
                            <div>
                                <div class="fw-semibold">Diskon 20% Semua Menu</div>
                                <small class="text-muted">Khusus weekday</small>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex align-items-center">
                            <img src="https://ui-avatars.com/api/?name=Kopi+Senja&background=3a0ca3&color=fff" class="user-avatar me-2" alt="Kopi Senja" style="width: 30px; height: 30px;">
                            <span>Kopi Senja</span>
                        </div>
                    </td>
                    <td>
                        <span class="badge bg-danger">20%</span>
                    </td>
                    <td>
                        <div class="text-center">
                            <div class="fw-semibold">1 Sep - 30 Sep 2023</div>
                            <small class="text-muted">30 hari</small>
                        </div>
                    </td>
                    <td>
                        <span class="status-badge bg-danger bg-opacity-15 text-danger border border-danger">
                            <i class="fas fa-trash me-1"></i>Menunggu Approve Delete
                        </span>
                    </td>
                    <td>
                        <div class="d-flex gap-2">
                            <button class="btn btn-action btn-success btn-sm">
                                <i class="fas fa-check me-1"></i>Approve Delete
                            </button>
                            <button class="btn btn-action btn-secondary btn-sm">
                                <i class="fas fa-times me-1"></i>Batalkan Delete
                            </button>
                            <button class="btn btn-action btn-primary btn-sm">
                                <i class="fas fa-eye me-1"></i>Detail
                            </button>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="pagination-container">
        <nav aria-label="Page navigation">
            <ul class="pagination justify-content-center mb-0">
                <li class="page-item disabled">
                    <a class="page-link" href="#" tabindex="-1" aria-disabled="true">
                        <i class="fas fa-chevron-left"></i>
                    </a>
                </li>
                <li class="page-item active"><a class="page-link" href="#">1</a></li>
                <li class="page-item"><a class="page-link" href="#">2</a></li>
                <li class="page-item"><a class="page-link" href="#">3</a></li>
                <li class="page-item">
                    <a class="page-link" href="#">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</div>

<style>
    .page-header {
        border-bottom: 1px solid #e9ecef;
        padding-bottom: 1rem;
    }

    .page-title {
        font-weight: 700;
        color: #2d3748;
        margin-bottom: 0.5rem;
    }

    .page-subtitle {
        color: #718096;
        font-size: 1rem;
    }

    .promo-table {
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        overflow: hidden;
    }

    .promo-table thead {
        background: linear-gradient(135deg, #4361ee 0%, #3a0ca3 100%);
        color: white;
    }

    .promo-table th {
        padding: 1rem;
        font-weight: 600;
        border: none;
    }

    .promo-table td {
        padding: 1rem;
        vertical-align: middle;
        border-color: #edf2f7;
    }

    .promo-table tbody tr {
        transition: all 0.2s ease;
    }

    .promo-table tbody tr:hover {
        background-color: #f8f9fa;
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    }

    .promo-icon {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .user-avatar {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        object-fit: cover;
    }

    .status-badge {
        padding: 0.5rem 0.8rem;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.8rem;
        display: inline-block;
        text-align: center;
        min-width: 120px;
    }

    .btn-action {
        padding: 0.35rem 0.6rem;
        border-radius: 8px;
        font-size: 0.8rem;
        transition: all 0.2s ease;
    }

    .btn-action:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }

    .table-controls {
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        padding: 1.5rem;
    }

    .search-box {
        position: relative;
    }

    .search-box input {
        padding-left: 2.5rem;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
    }

    .search-box i {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: #a0aec0;
    }

    .filter-btn {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 0.5rem 1rem;
        color: #4a5568;
        transition: all 0.2s ease;
    }

    .filter-btn:hover {
        background: #f7fafc;
        border-color: #cbd5e0;
    }

    .stats-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        padding: 1.5rem;
        text-align: center;
        transition: all 0.2s ease;
    }

    .stats-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    }

    .stats-icon {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
        font-size: 1.5rem;
    }

    .stats-value {
        font-weight: 700;
        font-size: 1.8rem;
        margin-bottom: 0.5rem;
    }

    .stats-label {
        color: #718096;
        font-size: 0.9rem;
    }

    .pagination-container {
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        padding: 1rem;
        margin-top: 1.5rem;
    }

    @media (max-width: 768px) {
        .table-responsive {
            border-radius: 12px;
            overflow: hidden;
        }

        .promo-table th,
        .promo-table td {
            padding: 0.75rem;
        }

        .btn-action {
            margin-bottom: 0.25rem;
        }

        .status-badge {
            min-width: 100px;
            font-size: 0.7rem;
        }
    }
</style>

<script>
    // Basic interaction for demo purposes
    document.querySelectorAll('.btn-action').forEach(button => {
        button.addEventListener('click', function() {
            const action = this.classList.contains('btn-success') ? 'approve' :
                          this.classList.contains('btn-danger') ? 'reject' :
                          this.classList.contains('btn-secondary') ? 'cancel' : 'view';

            const promoTitle = this.closest('tr').querySelector('.fw-semibold').textContent;

            if (action === 'approve') {
                if (confirm(`Approve promo: ${promoTitle}?`)) {
                    alert(`Promo ${promoTitle} telah disetujui!`);
                }
            } else if (action === 'reject') {
                if (confirm(`Tolak promo: ${promoTitle}?`)) {
                    alert(`Promo ${promoTitle} telah ditolak!`);
                }
            } else if (action === 'cancel') {
                if (confirm(`Batalkan permintaan hapus untuk promo: ${promoTitle}?`)) {
                    alert(`Permintaan hapus untuk promo ${promoTitle} telah dibatalkan!`);
                }
            } else if (action === 'view') {
                alert(`Melihat detail promo: ${promoTitle}`);
            }
        });
    });
</script>
@endsection
