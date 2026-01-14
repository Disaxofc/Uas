<?php
declare(strict_types=1);

require_once __DIR__ . "/data/dummy.php";

// default range: 30 hari terakhir
$endDefault = (new DateTimeImmutable('now'))->format('Y-m-d');
$startDefault = (new DateTimeImmutable('now'))->sub(new DateInterval('P29D'))->format('Y-m-d');

$start = parse_iso_date($_GET['start'] ?? $startDefault, $startDefault);
$end = parse_iso_date($_GET['end'] ?? $endDefault, $endDefault);

if ($start > $end) {
    [$start, $end] = [$end, $start];
}

$data = generate_data(days: 60, ordersCount: 260);
$orders = filter_orders($data['orders'], $start, $end);

// header CSV
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="orders_' . $start . '_to_' . $end . '.csv"');

$out = fopen('php://output', 'w');
fputcsv($out, ['id', 'date', 'customer', 'channel', 'status', 'total']);

usort($orders, fn($a, $b) => $b['date'] <=> $a['date']);

foreach ($orders as $o) {
    fputcsv($out, [
        $o['id'],
        $o['date']->format('Y-m-d H:i:s'),
        $o['customer'],
        $o['channel'],
        $o['status'],
        (string)round((float)$o['total']),
    ]);
}

fclose($out);
exit;
?>