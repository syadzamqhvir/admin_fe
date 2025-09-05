@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    <!-- Page Header -->
    <div class="page-header mb-4">
        <div class="row align-items-center">
            <div class="col">
                <h1 class="page-title">Data Merchant</h1>
                <p class="page-subtitle">Manajemen merchant yang menunggu persetujuan</p>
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
        <div class="col-md-4">
            <div class="stats-card">
                <div class="stats-icon bg-primary bg-opacity-10 text-primary">
                    <i class="fas fa-store"></i>
                </div>
                <div class="stats-value">24</div>
                <div class="stats-label">Total Merchant</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stats-card">
                <div class="stats-icon bg-warning bg-opacity-10 text-warning">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stats-value">12</div>
                <div class="stats-label">Menunggu Approval</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stats-card">
                <div class="stats-icon bg-success bg-opacity-10 text-success">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stats-value">10</div>
                <div class="stats-label">Telah Disetujui</div>
            </div>
        </div>
    </div>

    <!-- Table Controls -->
    <div class="table-controls mb-4">
        <div class="row align-items-center">
            <div class="col-md-6 mb-3 mb-md-0">
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" class="form-control" placeholder="Cari merchant...">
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

    <!-- Merchant Table -->
    <div class="table-responsive">
        <table class="table merchant-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama Merchant</th>
                    <th>Email</th>
                    <th>Tanggal Daftar</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="avatar rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                <i class="fas fa-utensils"></i>
                            </div>
                            <div>
                                <div class="fw-semibold">Warung Makan Sederhana</div>
                                <small class="text-muted">Food & Beverage</small>
                            </div>
                        </div>
                    </td>
                    <td>wmakan@mail.com</td>
                    <td>12 Apr 2023</td>
                    <td>
                        <span class="status-badge bg-warning bg-opacity-10 text-warning">
                            <i class="fas fa-clock me-1"></i>Pending
                        </span>
                    </td>
                    <td>
                        <div class="d-flex gap-2">
                            <button class="btn btn-action btn-success">
                                <i class="fas fa-check me-1"></i>Approve
                            </button>
                            <button class="btn btn-action btn-danger">
                                <i class="fas fa-times me-1"></i>Reject
                            </button>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="avatar rounded-circle bg-info bg-opacity-10 text-info d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                <i class="fas fa-coffee"></i>
                            </div>
                            <div>
                                <div class="fw-semibold">Kopi Senja</div>
                                <small class="text-muted">Cafe</small>
                            </div>
                        </div>
                    </td>
                    <td>kopi@mail.com</td>
                    <td>15 Apr 2023</td>
                    <td>
                        <span class="status-badge bg-warning bg-opacity-10 text-warning">
                            <i class="fas fa-clock me-1"></i>Pending
                        </span>
                    </td>
                    <td>
                        <div class="d-flex gap-2">
                            <button class="btn btn-action btn-success">
                                <i class="fas fa-check me-1"></i>Approve
                            </button>
                            <button class="btn btn-action btn-danger">
                                <i class="fas fa-times me-1"></i>Reject
                            </button>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>3</td>
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="avatar rounded-circle bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                <i class="fas fa-tshirt"></i>
                            </div>
                            <div>
                                <div class="fw-semibold">Butik Eleganti</div>
                                <small class="text-muted">Fashion</small>
                            </div>
                        </div>
                    </td>
                    <td>eleganti@mail.com</td>
                    <td>18 Apr 2023</td>
                    <td>
                        <span class="status-badge bg-success bg-opacity-10 text-success">
                            <i class="fas fa-check me-1"></i>Approved
                        </span>
                    </td>
                    <td>
                        <div class="d-flex gap-2">
                            <button class="btn btn-action btn-outline-secondary">
                                <i class="fas fa-eye me-1"></i>View
                            </button>
                            <button class="btn btn-action btn-outline-danger">
                                <i class="fas fa-ban me-1"></i>Revoke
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
                    <a class="page-link" href="#" tabindex="-1" aria-disabled="true">Previous</a>
                </li>
                <li class="page-item active"><a class="page-link" href="#">1</a></li>
                <li class="page-item"><a class="page-link" href="#">2</a></li>
                <li class="page-item"><a class="page-link" href="#">3</a></li>
                <li class="page-item">
                    <a class="page-link" href="#">Next</a>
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

    .merchant-table {
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        overflow: hidden;
    }

    .merchant-table thead {
        background: linear-gradient(135deg, #4361ee 0%, #3a0ca3 100%);
        color: white;
    }

    .merchant-table th {
        padding: 1rem;
        font-weight: 600;
        border: none;
    }

    .merchant-table td {
        padding: 1rem;
        vertical-align: middle;
        border-color: #edf2f7;
    }

    .merchant-table tbody tr {
        transition: all 0.2s ease;
    }

    .merchant-table tbody tr:hover {
        background-color: #f8f9fa;
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    }

    .status-badge {
        padding: 0.5rem 1rem;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.85rem;
    }

    .btn-action {
        padding: 0.4rem 0.8rem;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.85rem;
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

        .merchant-table th,
        .merchant-table td {
            padding: 0.75rem;
        }
    }
</style>

<script>
    // Basic interaction for demo purposes
    document.querySelectorAll('.btn-action').forEach(button => {
        button.addEventListener('click', function() {
            const action = this.classList.contains('btn-success') ? 'approve' :
                          this.classList.contains('btn-danger') ? 'reject' :
                          this.classList.contains('btn-outline-secondary') ? 'view' : 'revoke';

            const merchantName = this.closest('tr').querySelector('.fw-semibold').textContent;

            if (action === 'approve') {
                if (confirm(`Approve merchant ${merchantName}?`)) {
                    alert(`Merchant ${merchantName} telah disetujui!`);
                }
            } else if (action === 'reject') {
                if (confirm(`Tolak merchant ${merchantName}?`)) {
                    alert(`Merchant ${merchantName} telah ditolak!`);
                }
            }
        });
    });
</script>
@endsection
