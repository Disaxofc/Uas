<?php
declare(strict_types=1);

require_once __DIR__ . "/data/dummy.php";

$pageTitle = "Dashboard Toko Online";

// default range: 30 hari terakhir
$endDefault = (new DateTimeImmutable('now'))->format('Y-m-d');
$startDefault = (new DateTimeImmutable('now'))->sub(new DateInterval('P29D'))->format('Y-m-d');

$start = parse_iso_date($_GET['start'] ?? $startDefault, $startDefault);
$end = parse_iso_date($_GET['end'] ?? $endDefault, $endDefault);

// guard sederhana: jika start > end, swap
if ($start > $end) {
    [$start, $end] = [$end, $start];
}

$data = generate_data(days: 60, ordersCount: 260);
$ordersFiltered = filter_orders($data['orders'], $start, $end);

$kpi = compute_kpi($ordersFiltered);
$series = daily_series($ordersFiltered, $start, $end);
$top = top_products($ordersFiltered, 7);
$recent = recent_orders($ordersFiltered, 10);

require __DIR__ . "/partials/header.php";
?>

<div class="container-fluid">
    <div class="row g-0">
        <?php require __DIR__ . "/partials/sidebar.php"; ?>
        
        <div class="col-12 col-lg-10 p-3">
            <!-- Filter -->
            <div class="card shadow-soft mb-3">
                <div class="card-body">
                    <form class="row g-2 align-items-end" method="get" action="dashboard.php">
                        <div class="col-12 col-md-3">
                            <label class="form-label">Start</label>
                            <input type="date" class="form-control" name="start" value="<?= h($start) ?>">
                        </div>
                        <div class="col-12 col-md-3">
                            <label class="form-label">End</label>
                            <input type="date" class="form-control" name="end" value="<?= h($end) ?>">
                        </div>
                        <div class="col-12 col-md-3">
                            <button class="btn btn-primary w-100" type="submit">Terapkan</button>
                        </div>
                        <div class="col-12 col-md-3">
                            <a class="btn btn-outline-secondary w-100"
                               href="export_csv.php?start=<?= urlencode($start) ?>&end=<?= urlencode($end) ?>">
                                Export CSV
                            </a>
                        </div>
                    </form>
                    <div class="text-muted small mt-2">
                        Range: <span class="mono"><?= h($start) ?></span> - <span class="mono"><?= h($end) ?></span>
                        | Orders (filtered): <span class="mono"><?= count($ordersFiltered) ?></span>
                    </div>
                </div>
            </div>

            <!-- KPI -->
            <div class="row g-3 mb-3">
                <div class="col-12 col-md-3">
                    <div class="card shadow-soft">
                        <div class="card-body">
                            <div class="kpi-label">Omzet (Paid)</div>
                            <div class="kpi-value mono"><?= rp((float)$kpi['revenue']) ?></div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-3">
                    <div class="card shadow-soft">
                        <div class="card-body">
                            <div class="kpi-label">Transaksi (Paid)</div>
                            <div class="kpi-value mono"><?= (int)$kpi['orders'] ?></div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-3">
                    <div class="card shadow-soft">
                        <div class="card-body">
                            <div class="kpi-label">AOV</div>
                            <div class="kpi-value mono"><?= rp((float)$kpi['aov']) ?></div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-3">
                    <div class="card shadow-soft">
                        <div class="card-body">
                            <div class="kpi-label">Customer Baru (dummy)</div>
                            <div class="kpi-value mono"><?= (int)$kpi['new_customers'] ?></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Charts -->
            <div class="row g-3 mb-3">
                <div class="col-12 col-xl-8">
                    <div class="card shadow-soft">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div class="fw-semibold">Penjualan Harian</div>
                                <div class="text-muted small mono"><?= h($start) ?> - <?= h($end) ?></div>
                            </div>
                            <canvas id="salesChart" height="120"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-xl-4">
                    <div class="card shadow-soft">
                        <div class="card-body">
                            <div class="fw-semibold mb-2">Top Produk (Revenue)</div>
                            <canvas id="topChart" height="180"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Table -->
            <div class="card shadow-soft">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div class="fw-semibold">Order Terbaru (filtered)</div>
                        <div class="text-muted small">10 terakhir</div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-sm align-middle">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Tanggal</th>
                                    <th>Customer</th>
                                    <th>Channel</th>
                                    <th>Status</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recent as $order): ?>
                                <tr>
                                    <td class="mono">#<?= $order['id'] ?></td>
                                    <td class="mono"><?= h($order['date_iso']) ?></td>
                                    <td><?= h($order['customer']) ?></td>
                                    <td><span class="badge bg-secondary"><?= h($order['channel']) ?></span></td>
                                    <td>
                                        <?php if ($order['status'] == 'PAID'): ?>
                                            <span class="badge bg-success">PAID</span>
                                        <?php elseif ($order['status'] == 'PENDING'): ?>
                                            <span class="badge bg-warning">PENDING</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">CANCELLED</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="mono"><?= rp((float)$order['total']) ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Utility format angka jadi "1.234.567"
const fmtID = (n) => String(Math.round(Number(n))).replace(/\B(?=(\d{3})+(?!\d))/g, ".");

const salesLabels = <?= json_encode($series['labels'], JSON_UNESCAPED_UNICODE) ?>;
const salesValues = <?= json_encode($series['values'], JSON_UNESCAPED_UNICODE) ?>;

const topLabels = <?= json_encode($top['labels'], JSON_UNESCAPED_UNICODE) ?>;
const topValues = <?= json_encode($top['values'], JSON_UNESCAPED_UNICODE) ?>;

// Chart Penjualan Harian
new Chart(document.getElementById('salesChart'), {
    type: 'line',
    data: {
        labels: salesLabels,
        datasets: [{
            label: 'Revenue',
            data: salesValues,
            borderColor: '#4e73df',
            backgroundColor: 'rgba(78, 115, 223, 0.05)',
            tension: 0.4
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: { 
                ticks: { callback: (v) => 'Rp ' + fmtID(v) }
            }
        }
    }
});

// Chart Top Produk
new Chart(document.getElementById('topChart'), {
    type: 'bar',
    data: {
        labels: topLabels,
        datasets: [{
            label: 'Revenue',
            data: topValues,
            backgroundColor: '#36b9cc'
        }]
    },
    options: {
        indexAxis: 'y',
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            x: { 
                ticks: { callback: (v) => 'Rp ' + fmtID(v) }
            }
        }
    }
});
</script>

<?php require __DIR__ . "/partials/footer.php"; ?>