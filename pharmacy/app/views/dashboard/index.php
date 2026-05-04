<?php
$title = 'Dashboard';

$totalMedicines = $totalMedicines ?? 0;
$totalStock     = $totalStock ?? 0;
$expiring       = $expiring ?? ($expiringSoon ?? 0);
$expired        = $expired ?? ($expiredCount ?? 0);
$todaySales     = $todaySales ?? 0;

$chartLabels = $chartLabels ?? [];
$chartData   = $chartData ?? [];
$salesLabels = $salesLabels ?? [];
$salesData   = $salesData ?? [];
?>

<div class="dashboard-page">
    <div class="dashboard-hero">
        <div class="dashboard-hero__content">
            <div class="dashboard-badge">📊 Tổng quan hệ thống</div>
            <h1>Admin Dashboard</h1>
            <p>Theo dõi nhanh tình hình thuốc, tồn kho, hạn dùng và hoạt động bán hàng trong ngày.</p>
        </div>

        <div class="dashboard-hero__stats">
            <div class="hero-mini-card">
                <span class="hero-mini-card__icon">💊</span>
                <div>
                    <strong><?= (int)$totalMedicines ?></strong>
                    <small>Loại thuốc</small>
                </div>
            </div>

            <div class="hero-mini-card">
                <span class="hero-mini-card__icon">📦</span>
                <div>
                    <strong><?= (int)$totalStock ?></strong>
                    <small>Tổng tồn kho</small>
                </div>
            </div>
        </div>
    </div>

    <div class="dashboard-stats">
        <div class="dashboard-stat stat-green">
            <div class="dashboard-stat__top">
                <span class="dashboard-stat__icon">💊</span>
                <span class="dashboard-stat__label">Tổng thuốc</span>
            </div>
            <div class="dashboard-stat__value"><?= (int)$totalMedicines ?></div>
            <div class="dashboard-stat__hint">Số loại thuốc hiện có trong hệ thống</div>
        </div>

        <div class="dashboard-stat stat-blue">
            <div class="dashboard-stat__top">
                <span class="dashboard-stat__icon">📦</span>
                <span class="dashboard-stat__label">Tổng tồn kho</span>
            </div>
            <div class="dashboard-stat__value"><?= (int)$totalStock ?></div>
            <div class="dashboard-stat__hint">Tổng số lượng thuốc còn trong kho</div>
        </div>

        <div class="dashboard-stat stat-orange">
            <div class="dashboard-stat__top">
                <span class="dashboard-stat__icon">⏰</span>
                <span class="dashboard-stat__label">Sắp hết hạn</span>
            </div>
            <div class="dashboard-stat__value"><?= (int)$expiring ?></div>
            <div class="dashboard-stat__hint">Các lô thuốc hết hạn trong 30 ngày tới</div>
        </div>

        <div class="dashboard-stat stat-red">
            <div class="dashboard-stat__top">
                <span class="dashboard-stat__icon">❌</span>
                <span class="dashboard-stat__label">Đã hết hạn</span>
            </div>
            <div class="dashboard-stat__value"><?= (int)$expired ?></div>
            <div class="dashboard-stat__hint">Các lô thuốc đã quá hạn sử dụng</div>
        </div>

        <div class="dashboard-stat stat-pink">
            <div class="dashboard-stat__top">
                <span class="dashboard-stat__icon">🧾</span>
                <span class="dashboard-stat__label">Bán hôm nay</span>
            </div>
            <div class="dashboard-stat__value"><?= (int)$todaySales ?></div>
            <div class="dashboard-stat__hint">Số đơn bán được tạo trong hôm nay</div>
        </div>
    </div>

    <div class="dashboard-actions-card">
        <div class="section-header">
            <div>
                <h2>Chức năng nhanh</h2>
                <p>Truy cập nhanh các tác vụ thường dùng.</p>
            </div>
        </div>

        <div class="quick-actions">
            <a class="quick-action qa-green" href="/pharmacy/public/medicine/index">
                <span class="quick-action__icon">💊</span>
                <span>Quản lý thuốc</span>
            </a>

            <a class="quick-action qa-blue" href="/pharmacy/public/batch/create">
                <span class="quick-action__icon">📥</span>
                <span>Nhập lô thuốc</span>
            </a>

            <a class="quick-action qa-orange" href="/pharmacy/public/inventory/index">
                <span class="quick-action__icon">📦</span>
                <span>Tồn kho</span>
            </a>

            <a class="quick-action qa-red" href="/pharmacy/public/sale/create">
                <span class="quick-action__icon">💰</span>
                <span>Bán thuốc</span>
            </a>

            <a class="quick-action qa-purple" href="/pharmacy/public/alert/expiring">
                <span class="quick-action__icon">⚠️</span>
                <span>Cảnh báo hạn dùng</span>
            </a>
        </div>
    </div>

    <div class="dashboard-charts">
        <div class="chart-card">
            <div class="section-header">
                <div>
                    <h2>📦 Top 5 thuốc tồn kho nhiều nhất</h2>
                    <p>Nhóm thuốc đang chiếm số lượng lớn trong kho.</p>
                </div>
            </div>
            <div class="chart-wrap">
                <canvas id="stockChart"></canvas>
            </div>
        </div>

        <div class="chart-card">
            <div class="section-header">
                <div>
                    <h2>💰 Doanh thu 7 ngày gần nhất</h2>
                    <p>Theo dõi xu hướng bán hàng trong tuần.</p>
                </div>
            </div>
            <div class="chart-wrap">
                <canvas id="salesChart"></canvas>
            </div>
        </div>
    </div>
</div>

<style>
.dashboard-page {
    padding: 10px 8px 32px;
}

.dashboard-hero {
    background: linear-gradient(135deg, #16a34a 0%, #22c55e 55%, #4ade80 100%);
    border-radius: 26px;
    padding: 28px;
    color: #fff;
    display: flex;
    justify-content: space-between;
    align-items: stretch;
    gap: 24px;
    box-shadow: 0 18px 40px rgba(34, 197, 94, 0.18);
    margin-bottom: 24px;
    overflow: hidden;
    position: relative;
}

.dashboard-hero::after {
    content: "";
    position: absolute;
    right: -70px;
    top: -70px;
    width: 220px;
    height: 220px;
    background: rgba(255,255,255,0.10);
    border-radius: 50%;
}

.dashboard-hero__content {
    position: relative;
    z-index: 1;
    max-width: 720px;
}

.dashboard-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(255,255,255,0.16);
    color: #fff;
    padding: 8px 14px;
    border-radius: 999px;
    font-size: 14px;
    font-weight: 700;
    margin-bottom: 14px;
    backdrop-filter: blur(6px);
}

.dashboard-hero h1 {
    margin: 0 0 10px;
    font-size: 44px;
    line-height: 1.1;
    font-weight: 800;
}

.dashboard-hero p {
    margin: 0;
    font-size: 17px;
    line-height: 1.7;
    color: rgba(255,255,255,0.92);
}

.dashboard-hero__stats {
    position: relative;
    z-index: 1;
    min-width: 280px;
    display: flex;
    flex-direction: column;
    gap: 14px;
    justify-content: center;
}

.hero-mini-card {
    display: flex;
    align-items: center;
    gap: 14px;
    background: rgba(255,255,255,0.14);
    border: 1px solid rgba(255,255,255,0.18);
    border-radius: 18px;
    padding: 16px 18px;
    backdrop-filter: blur(8px);
}

.hero-mini-card__icon {
    width: 50px;
    height: 50px;
    border-radius: 14px;
    background: rgba(255,255,255,0.20);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
}

.hero-mini-card strong {
    display: block;
    font-size: 28px;
    line-height: 1.1;
    margin-bottom: 4px;
}

.hero-mini-card small {
    font-size: 14px;
    color: rgba(255,255,255,0.9);
}

.dashboard-stats {
    display: grid;
    grid-template-columns: repeat(5, minmax(180px, 1fr));
    gap: 18px;
    margin-bottom: 24px;
}

.dashboard-stat {
    border-radius: 22px;
    padding: 22px 22px 20px;
    color: #fff;
    box-shadow: 0 12px 28px rgba(15, 23, 42, 0.08);
    position: relative;
    overflow: hidden;
}

.dashboard-stat::after {
    content: "";
    position: absolute;
    right: -22px;
    top: -22px;
    width: 90px;
    height: 90px;
    background: rgba(255,255,255,0.12);
    border-radius: 50%;
}

.dashboard-stat__top,
.dashboard-stat__value,
.dashboard-stat__hint {
    position: relative;
    z-index: 1;
}

.dashboard-stat__top {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 16px;
}

.dashboard-stat__icon {
    font-size: 24px;
}

.dashboard-stat__label {
    font-size: 16px;
    font-weight: 700;
}

.dashboard-stat__value {
    font-size: 40px;
    font-weight: 800;
    line-height: 1;
    margin-bottom: 10px;
}

.dashboard-stat__hint {
    font-size: 14px;
    line-height: 1.5;
    color: rgba(255,255,255,0.95);
}

.stat-green { background: linear-gradient(135deg, #22c55e, #16a34a); }
.stat-blue  { background: linear-gradient(135deg, #3b82f6, #2563eb); }
.stat-orange{ background: linear-gradient(135deg, #f59e0b, #ea580c); }
.stat-red   { background: linear-gradient(135deg, #ef4444, #b91c1c); }
.stat-pink  { background: linear-gradient(135deg, #f97316, #ef4444); }

.dashboard-actions-card,
.chart-card {
    background: #fff;
    border-radius: 24px;
    box-shadow: 0 12px 30px rgba(15, 23, 42, 0.08);
}

.dashboard-actions-card {
    padding: 24px;
    margin-bottom: 24px;
}

.section-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 12px;
    margin-bottom: 18px;
}

.section-header h2 {
    margin: 0 0 6px;
    font-size: 30px;
    color: #111827;
    font-weight: 800;
}

.section-header p {
    margin: 0;
    color: #6b7280;
    font-size: 15px;
}

.quick-actions {
    display: grid;
    grid-template-columns: repeat(5, minmax(150px, 1fr));
    gap: 16px;
}

.quick-action {
    min-height: 88px;
    border-radius: 18px;
    padding: 16px 18px;
    text-decoration: none;
    color: #fff;
    display: flex;
    flex-direction: column;
    gap: 12px;
    justify-content: center;
    font-weight: 700;
    box-shadow: 0 10px 22px rgba(15, 23, 42, 0.08);
    transition: transform 0.18s ease, box-shadow 0.18s ease;
}

.quick-action:hover {
    transform: translateY(-4px);
    box-shadow: 0 16px 28px rgba(15, 23, 42, 0.12);
    color: #fff;
}

.quick-action__icon {
    font-size: 24px;
    line-height: 1;
}

.qa-green  { background: linear-gradient(135deg, #22c55e, #16a34a); }
.qa-blue   { background: linear-gradient(135deg, #3b82f6, #2563eb); }
.qa-orange { background: linear-gradient(135deg, #f59e0b, #ea580c); }
.qa-red    { background: linear-gradient(135deg, #ef4444, #dc2626); }
.qa-purple { background: linear-gradient(135deg, #8b5cf6, #7c3aed); }

.dashboard-charts {
    display: grid;
    grid-template-columns: 1fr;
    gap: 24px;
}

.chart-card {
    padding: 24px;
}

.chart-wrap {
    position: relative;
    width: 100%;
    min-height: 360px;
}

.chart-wrap canvas {
    width: 100% !important;
    height: 360px !important;
}

@media (max-width: 1400px) {
    .dashboard-stats {
        grid-template-columns: repeat(3, minmax(180px, 1fr));
    }

    .quick-actions {
        grid-template-columns: repeat(3, minmax(150px, 1fr));
    }
}

@media (max-width: 992px) {
    .dashboard-hero {
        flex-direction: column;
    }

    .dashboard-hero h1 {
        font-size: 36px;
    }

    .dashboard-stats {
        grid-template-columns: repeat(2, minmax(160px, 1fr));
    }

    .quick-actions {
        grid-template-columns: repeat(2, minmax(140px, 1fr));
    }

    .section-header h2 {
        font-size: 26px;
    }
}

@media (max-width: 640px) {
    .dashboard-page {
        padding: 6px 0 24px;
    }

    .dashboard-hero {
        border-radius: 20px;
        padding: 20px;
    }

    .dashboard-hero h1 {
        font-size: 30px;
    }

    .dashboard-stats {
        grid-template-columns: 1fr;
    }

    .quick-actions {
        grid-template-columns: 1fr;
    }

    .chart-card,
    .dashboard-actions-card {
        padding: 18px;
    }

    .chart-wrap,
    .chart-wrap canvas {
        min-height: 280px;
        height: 280px !important;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const stockCanvas = document.getElementById('stockChart');
    const salesCanvas = document.getElementById('salesChart');

    if (typeof Chart === 'undefined') {
        console.warn('Chart.js chưa được load.');
        return;
    }

    if (stockCanvas) {
        if (window.dashboardStockChart) {
            window.dashboardStockChart.destroy();
        }

        window.dashboardStockChart = new Chart(stockCanvas, {
            type: 'bar',
            data: {
                labels: <?= json_encode($chartLabels, JSON_UNESCAPED_UNICODE) ?>,
                datasets: [{
                    label: 'Tồn kho',
                    data: <?= json_encode($chartData) ?>,
                    backgroundColor: '#3b82f6',
                    borderRadius: 10,
                    maxBarThickness: 48
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        labels: {
                            boxWidth: 14,
                            usePointStyle: true
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        },
                        grid: {
                            color: 'rgba(148, 163, 184, 0.18)'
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

    if (salesCanvas) {
        if (window.dashboardSalesChart) {
            window.dashboardSalesChart.destroy();
        }

        window.dashboardSalesChart = new Chart(salesCanvas, {
            type: 'line',
            data: {
                labels: <?= json_encode($salesLabels, JSON_UNESCAPED_UNICODE) ?>,
                datasets: [{
                    label: 'Doanh thu',
                    data: <?= json_encode($salesData) ?>,
                    borderColor: '#22c55e',
                    backgroundColor: 'rgba(34, 197, 94, 0.12)',
                    fill: true,
                    tension: 0.35,
                    pointRadius: 4,
                    pointHoverRadius: 5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        labels: {
                            boxWidth: 14,
                            usePointStyle: true
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(148, 163, 184, 0.18)'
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