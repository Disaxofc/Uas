<?php declare(strict_types=1); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= isset($pageTitle) ? htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') : 'Dashboard' ?></title>
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
    
    <style>
        body { background: #f6f7fb; }
        .card { border-radius: 16px; }
        .shadow-soft { box-shadow: 0 10px 26px 0 rgba(0,0,0,0.06); }
        .kpi-label { font-size: .85rem; color: #ac75cd; }
        .kpi-value { font-size: 1.6rem; font-weight: 800; }
        .sidebar { min-height: calc(100vh - 56px); }
        .nav-pills .nav-link.active { font-weight: 700; }
        .mono { font-variant-numeric: tabular-nums; }
        .navbar { height: 56px; }
    </style>
</head>
<body>
<nav class="navbar bg-white border-bottom">
    <div class="container-fluid px-3">
        <div class="d-flex align-items-center gap-2">
            <span class="fw-semibold">Toko Online</span>
            <span class="badge text-bg-secondary">Dashboard</span>
        </div>
        <div class="text-muted small">Frontend only (dummy data)</div>
    </div>
</nav>