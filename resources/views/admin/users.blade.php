@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    <!-- Page Header -->
    <div class="page-header mb-4">
        <div class="row align-items-center">
            <div class="col">
                <h1 class="page-title">Data User</h1>
                <p class="page-subtitle">Manajemen pengguna sistem dan program reward</p>
            </div>
            <div class="col-auto">
                <button class="btn btn-primary">
                    <i class="fas fa-cog me-2"></i>Kelola Reward
                </button>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="stats-card">
                <div class="stats-icon bg-primary bg-opacity-10 text-primary">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stats-value">42</div>
                <div class="stats-label">Total Users</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <div class="stats-icon bg-warning bg-opacity-10 text-warning">
                    <i class="fas fa-crown"></i>
                </div>
                <div class="stats-value">8</div>
                <div class="stats-label">Gold Members</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <div class="stats-icon bg-secondary bg-opacity-10 text-secondary">
                    <i class="fas fa-award"></i>
                </div>
                <div class="stats-value">15</div>
                <div class="stats-label">Silver Members</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <div class="stats-icon bg-info bg-opacity-10 text-info">
                    <i class="fas fa-user-plus"></i>
                </div>
                <div class="stats-value">5</div>
                <div class="stats-label">New This Week</div>
            </div>
        </div>
    </div>

    <!-- Reward Progress Section -->
    <div class="card border-0 rounded-4 shadow-sm mb-4">
        <div class="card-header bg-white border-0">
            <h5 class="fw-bold mb-0">Progress Reward User</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="fw-semibold">Level Silver</span>
                        <span class="text-muted">10 transaksi</span>
                    </div>
                    <div class="progress" style="height: 12px;">
                        <div class="progress-bar bg-secondary" role="progressbar" style="width: 70%" aria-valuenow="70" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <small class="text-muted">7/10 transaksi untuk mencapai Silver</small>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="fw-semibold">Level Gold</span>
                        <span class="text-muted">25 transaksi</span>
                    </div>
                    <div class="progress" style="height: 12px;">
                        <div class="progress-bar bg-warning" role="progressbar" style="width: 32%" aria-valuenow="32" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <small class="text-muted">8/25 transaksi untuk mencapai Gold</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Table Controls -->
    <div class="table-controls mb-4">
        <div class="row align-items-center">
            <div class="col-md-6 mb-3 mb-md-0">
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" class="form-control" placeholder="Cari user...">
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

    <!-- User Table -->
    <div class="table-responsive">
        <table class="table user-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama User</th>
                    <th>Email</th>
                    <th>Level Reward</th>
                    <th>Progress</th>
                    <th>Terdaftar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>
                        <div class="d-flex align-items-center">
                            <img src="https://ui-avatars.com/api/?name=Vira&background=4361ee&color=fff" class="user-avatar me-3" alt="Vira">
                            <div>
                                <div class="fw-semibold">Vira</div>
                                <small class="text-muted">@vira</small>
                            </div>
                        </div>
                    </td>
                    <td>vira@mail.com</td>
                    <td>
                        <span class="badge bg-warning">
                            <i class="fas fa-crown me-1"></i>Gold
                        </span>
                    </td>
                    <td>
                        <div class="progress" style="height: 8px; width: 80px;">
                            <div class="progress-bar bg-warning" role="progressbar" style="width: 100%" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <small>25/25 transaksi</small>
                    </td>
                    <td>2025-08-01</td>
                    <td>
                        <div class="d-flex gap-2">
                            <button class="btn btn-action btn-primary btn-sm">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn btn-action btn-info btn-sm">
                                <i class="fas fa-gift"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>
                        <div class="d-flex align-items-center">
                            <img src="https://ui-avatars.com/api/?name=Adit&background=3a0ca3&color=fff" class="user-avatar me-3" alt="Adit">
                            <div>
                                <div class="fw-semibold">Adit</div>
                                <small class="text-muted">@adit</small>
                            </div>
                        </div>
                    </td>
                    <td>adit@mail.com</td>
                    <td>
                        <span class="badge bg-secondary">
                            <i class="fas fa-award me-1"></i>Silver
                        </span>
                    </td>
                    <td>
                        <div class="progress" style="height: 8px; width: 80px;">
                            <div class="progress-bar bg-secondary" role="progressbar" style="width: 70%" aria-valuenow="70" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <small>7/10 transaksi</small>
                    </td>
                    <td>2025-08-15</td>
                    <td>
                        <div class="d-flex gap-2">
                            <button class="btn btn-action btn-primary btn-sm">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn btn-action btn-info btn-sm">
                                <i class="fas fa-gift"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>3</td>
                    <td>
                        <div class="d-flex align-items-center">
                            <img src="https://ui-avatars.com/api/?name=Rina&background=f72585&color=fff" class="user-avatar me-3" alt="Rina">
                            <div>
                                <div class="fw-semibold">Rina</div>
                                <small class="text-muted">@rina</small>
                            </div>
                        </div>
                    </td>
                    <td>rina@mail.com</td>
                    <td>
                        <span class="badge bg-dark">
                            <i class="fas fa-user me-1"></i>Regular
                        </span>
                    </td>
                    <td>
                        <div class="progress" style="height: 8px; width: 80px;">
                            <div class="progress-bar bg-dark" role="progressbar" style="width: 32%" aria-valuenow="32" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <small>8/25 transaksi</small>
                    </td>
                    <td>2025-08-20</td>
                    <td>
                        <div class="d-flex gap-2">
                            <button class="btn btn-action btn-primary btn-sm">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn btn-action btn-info btn-sm">
                                <i class="fas fa-gift"></i>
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

    .user-table {
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        overflow: hidden;
    }

    .user-table thead {
        background: linear-gradient(135deg, #4361ee 0%, #3a0ca3 100%);
        color: white;
    }

    .user-table th {
        padding: 1rem;
        font-weight: 600;
        border: none;
    }

    .user-table td {
        padding: 1rem;
        vertical-align: middle;
        border-color: #edf2f7;
    }

    .user-table tbody tr {
        transition: all 0.2s ease;
    }

    .user-table tbody tr:hover {
        background-color: #f8f9fa;
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    }

    .user-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        object-fit: cover;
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

    .badge {
        padding: 0.5rem 0.8rem;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.8rem;
    }

    @media (max-width: 768px) {
        .table-responsive {
            border-radius: 12px;
            overflow: hidden;
        }

        .user-table th,
        .user-table td {
            padding: 0.75rem;
        }
    }
</style>

<script>
    // Basic interaction for demo purposes
    document.querySelectorAll('.btn-action').forEach(button => {
        button.addEventListener('click', function() {
            const action = this.classList.contains('btn-primary') ? 'view' : 'reward';
            const userName = this.closest('tr').querySelector('.fw-semibold').textContent;

            if (action === 'view') {
                alert(`Melihat detail user: ${userName}`);
            } else if (action === 'reward') {
                alert(`Mengelola reward untuk user: ${userName}`);
            }
        });
    });
</script>
@endsection
