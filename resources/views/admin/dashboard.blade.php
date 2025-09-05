@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    <!-- Page Header -->
    <div class="page-header mb-4">
        <div class="row align-items-center">
            <div class="col">
                <h1 class="page-title">Dashboard Admin</h1>
                <p class="page-subtitle">Selamat datang, mari kelola platform Anda</p>
            </div>
            <div class="col-auto">
                <button class="btn btn-outline-secondary btn-sm rounded-pill">
                    <i class="fas fa-calendar-alt me-2"></i>{{ date('d M Y') }}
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
                <div class="stats-value">1,245</div>
                <div class="stats-label">Total Users</div>
                <div class="stats-change text-success">
                    <i class="fas fa-arrow-up"></i> +12%
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <div class="stats-icon bg-success bg-opacity-10 text-success">
                    <i class="fas fa-store"></i>
                </div>
                <div class="stats-value">312</div>
                <div class="stats-label">Total Merchants</div>
                <div class="stats-change text-success">
                    <i class="fas fa-arrow-up"></i> +5%
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <div class="stats-icon bg-warning bg-opacity-10 text-warning">
                    <i class="fas fa-tags"></i>
                </div>
                <div class="stats-value">876</div>
                <div class="stats-label">Total Promotions</div>
                <div class="stats-change text-success">
                    <i class="fas fa-arrow-up"></i> +23%
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <div class="stats-icon bg-info bg-opacity-10 text-info">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div class="stats-value">98%</div>
                <div class="stats-label">Active Rate</div>
                <div class="stats-change text-success">
                    <i class="fas fa-arrow-up"></i> +2%
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="row">
        <!-- Left Column -->
        <div class="col-lg-8">
            <!-- Revenue Chart -->
            <div class="card border-0 rounded-4 shadow-sm mb-4">
                <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center py-3">
                    <h5 class="fw-bold mb-0">Revenue Updates</h5>
                    <button class="btn btn-outline-primary btn-sm rounded-pill">View Report</button>
                </div>
                <div class="card-body">
                    <div class="chart-container" style="height: 250px;">
                        <canvas id="revenueChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card border-0 rounded-4 shadow-sm">
                <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center py-3">
                    <h5 class="fw-bold mb-0">Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <a href="{{ route('admin.users') }}" class="card action-card h-100 text-decoration-none">
                                <div class="card-body text-center p-4">
                                    <div class="action-icon bg-primary bg-opacity-10 text-primary rounded-3 p-3 mb-3 mx-auto">
                                        <i class="fas fa-users fa-2x"></i>
                                    </div>
                                    <h6 class="fw-semibold mb-2">Manage Users</h6>
                                    <p class="text-muted small mb-0">1,245 total users</p>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="{{ route('admin.merchants') }}" class="card action-card h-100 text-decoration-none">
                                <div class="card-body text-center p-4">
                                    <div class="action-icon bg-success bg-opacity-10 text-success rounded-3 p-3 mb-3 mx-auto">
                                        <i class="fas fa-store fa-2x"></i>
                                    </div>
                                    <h6 class="fw-semibold mb-2">Review Merchants</h6>
                                    <p class="text-muted small mb-0">25 pending approval</p>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="{{ route('admin.promos') }}" class="card action-card h-100 text-decoration-none">
                                <div class="card-body text-center p-4">
                                    <div class="action-icon bg-warning bg-opacity-10 text-warning rounded-3 p-3 mb-3 mx-auto">
                                        <i class="fas fa-tags fa-2x"></i>
                                    </div>
                                    <h6 class="fw-semibold mb-2">Review Promotions</h6>
                                    <p class="text-muted small mb-0">48 need review</p>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column -->
        <div class="col-lg-4">
            <!-- Admin Profile -->
            <div class="card border-0 rounded-4 shadow-sm mb-4">
                <div class="card-body text-center p-4">
                    <div class="position-relative d-inline-block mb-3">
                        <img src="https://ui-avatars.com/api/?name=Admin&background=4361ee&color=fff&size=80&rounded=true"
                             alt="Admin Avatar" class="rounded-circle" width="80" height="80">
                        <span class="position-absolute bottom-0 end-0 bg-success rounded-circle border border-white"
                              style="width: 20px; height: 20px;"></span>
                    </div>
                    <h5 class="fw-bold mb-1">System Admin</h5>
                    <small class="text-muted d-block mb-3">Sr. Administrator</small>

                    <div class="text-start">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted small">Company</span>
                            <span class="small fw-semibold">FoxHR Pte Ltd.</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted small">Login Date</span>
                            <span class="small fw-semibold">{{ date('d/m/Y') }}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted small">Access Level</span>
                            <span class="small fw-semibold">Full Access</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="card border-0 rounded-4 shadow-sm">
                <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center py-3">
                    <h5 class="fw-bold mb-0">Recent Activity</h5>
                    <small class="text-muted">Last 24 hours</small>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-success rounded-circle me-3 d-flex align-items-center justify-content-center"
                                 style="width: 12px; height: 12px;"></div>
                            <div class="flex-grow-1">
                                <small class="text-muted">2 hours ago</small>
                                <p class="mb-0">New merchant registration approved: <strong>Cafe Delicious</strong></p>
                            </div>
                        </div>
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-warning rounded-circle me-3 d-flex align-items-center justify-content-center"
                                 style="width: 12px; height: 12px;"></div>
                            <div class="flex-grow-1">
                                <small class="text-muted">5 hours ago</small>
                                <p class="mb-0">3 new promotions submitted for review</p>
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <div class="bg-info rounded-circle me-3 d-flex align-items-center justify-content-center"
                                 style="width: 12px; height: 12px;"></div>
                            <div class="flex-grow-1">
                                <small class="text-muted">8 hours ago</small>
                                <p class="mb-0">15 new users registered to the platform</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Payment Gateways -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card border-0 rounded-4 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="fw-bold mb-0">Payment Gateways</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <div class="payment-method">
                                <div class="payment-icon bg-primary rounded-circle p-3 mb-2 mx-auto">
                                    <i class="fas fa-wallet text-white"></i>
                                </div>
                                <div class="text-center">
                                    <h6 class="fw-semibold mb-1">Wallet</h6>
                                    <p class="text-success mb-0">+$4,233</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="payment-method">
                                <div class="payment-icon bg-success rounded-circle p-3 mb-2 mx-auto">
                                    <i class="fas fa-credit-card text-white"></i>
                                </div>
                                <div class="text-center">
                                    <h6 class="fw-semibold mb-1">Credit Card</h6>
                                    <p class="text-danger mb-0">-$4,336</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="payment-method">
                                <div class="payment-icon bg-info rounded-circle p-3 mb-2 mx-auto">
                                    <i class="fab fa-paypal text-white"></i>
                                </div>
                                <div class="text-center">
                                    <h6 class="fw-semibold mb-1">PayPal</h6>
                                    <p class="text-danger mb-0">-$4,336</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="payment-method">
                                <div class="payment-icon bg-warning rounded-circle p-3 mb-2 mx-auto">
                                    <i class="fab fa-bitcoin text-white"></i>
                                </div>
                                <div class="text-center">
                                    <h6 class="fw-semibold mb-1">Bit Payment</h6>
                                    <p class="text-danger mb-0">-$4,323</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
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
    margin-bottom: 0.5rem;
}

.stats-change {
    font-size: 0.8rem;
    font-weight: 600;
}

.action-card {
    border: 1px solid #e9ecef;
    border-radius: 12px;
    transition: all 0.2s ease;
}

.action-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    border-color: #4361ee;
}

.action-icon {
    width: 60px;
    height: 60px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.payment-method {
    text-align: center;
    padding: 1.5rem;
    border-radius: 12px;
    background: #f8f9fa;
    transition: all 0.2s ease;
}

.payment-method:hover {
    background: white;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    transform: translateY(-2px);
}

.payment-icon {
    width: 50px;
    height: 50px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.timeline {
    position: relative;
}

.timeline::before {
    content: '';
    position: absolute;
    left: 6px;
    top: 0;
    bottom: 0;
    width: 2px;
    background: linear-gradient(to bottom, #dee2e6, transparent);
}

.chart-container {
    position: relative;
    height: 250px;
}

@media (max-width: 768px) {
    .container-fluid {
        padding: 1rem;
    }

    .stats-card {
        margin-bottom: 1rem;
    }

    .action-card {
        margin-bottom: 1rem;
    }
}
</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Revenue Chart
    const ctx = document.getElementById('revenueChart');
    if (ctx) {
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                datasets: [{
                    label: 'Revenue',
                    data: [23, 40, 65, 85, 45, 70, 90, 110, 95, 120, 150, 180],
                    borderColor: '#4361ee',
                    backgroundColor: 'rgba(67, 97, 238, 0.1)',
                    fill: true,
                    tension: 0.4,
                    borderWidth: 3
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            drawBorder: false
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    }
});
</script>

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
@endsection
