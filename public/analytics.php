<?php
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/Event.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

requireLogin();

$event = new Event();

try {
    require_once __DIR__ . '/../services/AnalyticsService.php';
    $analytics = new AnalyticsService(getDBConnection());

    
    if (!empty($_SESSION['role']) && $_SESSION['role'] === 'admin') {
        
        try {
            $analytics->runUpdateMetrics(false, false);
        } catch (Exception $e) {
            
        }
    }

    $rawParticipants = $analytics->getParticipantsPerEvent(10);
    $participantData = array_map(function($r) {
        return [
            'id' => $r['id'] ?? null,
            'title' => $r['title'] ?? 'Untitled',
            'participant_count' => isset($r['participants']) ? (int)$r['participants'] : (int)($r['participant_count'] ?? 0),
            'category' => $r['category'] ?? null
        ];
    }, $rawParticipants);

    
    usort($participantData, function($a, $b) {
        return $b['participant_count'] <=> $a['participant_count'];
    });

    
    $maxParticipants = !empty($participantData) ? max(array_column($participantData, 'participant_count')) : 1;

    $monthlySeries = $analytics->getEventsPerMonth(12);
    $monthlyData = [];
    foreach ($monthlySeries['labels'] as $i => $label) {
        $monthlyData[] = ['month' => $label, 'event_count' => $monthlySeries['data'][$i] ?? 0];
    }

    $rawCategories = $analytics->getCategoryDistribution();
    $categoryData = array_map(function($c) {
        return ['name' => $c['category'], 'color' => '#' . substr(md5($c['category']), 0, 6), 'event_count' => (int)$c['count']];
    }, $rawCategories);

} catch (Exception $e) {
    $error = $e->getMessage();
    $participantData = [];
    $monthlyData = [];
    $categoryData = [];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analytics - Sistem Manajemen Event Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= asset_url('assets/css/app.css') ?>" rel="stylesheet">
    <link rel="icon" href="<?= asset_url('assets/images/logo.png') ?>" type="image/png">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            background: #f8f9fa;
        }

        .main-content {
            padding: 2rem;
        }
        @media (max-width: 767px) {
            .main-content {
                padding: 1rem;
            }
        }
        
        .stats-row > [class*='col-'] { display: flex; }
        .stats-row .stats-card { width: 100%; height: 100%; }
        
        .stats-card {
            background: #fff;
            border-radius: 12px;
            padding: 1.25rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            transition: transform 180ms ease, box-shadow 180ms ease;
            will-change: transform;
        }
        
        .stats-card:hover,
        .stats-card:focus-within {
            transform: translateY(-6px);
            box-shadow: 0 8px 22px rgba(0,0,0,0.12);
        }
        
        .stats-card:active {
            transform: translateY(-4px);
            box-shadow: 0 6px 18px rgba(0,0,0,0.12);
        }
        
        .stats-card h6 {
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 0.5rem;
        }
        
        .stats-card h3 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.25rem;
        }
        
        .stats-card small {
            font-size: 0.75rem;
        }
        
        .chart-container {
            background: #fff;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            margin-bottom: 1.5rem;
        }
        
        .chart-container h5 {
            font-weight: 600;
            color: #1a202c;
        }
        
        .chart-container canvas {
            max-height: 300px;
        }
        
        .chart-container .table-responsive {
            max-height: 400px;
            overflow: auto;
        }
        
        .chart-container .table-responsive thead th {
            position: sticky;
            top: 0;
            z-index: 2;
            background: #fff;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        
        .chart-container .table {
            margin-bottom: 0;
        }
        
        @media (max-width: 767px) {
            .stats-card {
                padding: 0.75rem;
                font-size: 0.9rem;
                min-height: 100px;
            }
            .stats-card .d-flex { gap: 0.5rem; }
            .stats-card .ms-3 {
                width: 32px;
                height: 32px;
                margin-left: 0.5rem !important;
            }
            .stats-card h6 {
                font-size: 0.65rem;
                margin-bottom: 0.25rem;
            }
            .stats-card h3 {
                font-size: 1.25rem;
                margin-bottom: 0.25rem;
            }
            .stats-card small {
                font-size: 0.6rem;
            }
            .stats-card .fa-2x {
                font-size: 1.15rem !important;
            }
            .chart-container {
                padding: 1rem;
            }
            .chart-container h5 {
                font-size: 1rem;
            }
        }
        
        @media (min-width: 768px) {
            .chart-container canvas {
                max-height: 350px;
            }
        }
        
        @media (min-width: 1200px) {
            .chart-container canvas {
                max-height: 400px;
            }
        }
    </style>
</head>
<body>
    <?php include __DIR__ . '/../partials/navbar.php'; ?>
    
    <div class="container-fluid">
        <main class="main-content">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Analytics Dashboard</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <div class="btn-group me-2">
                                <a href="/analytics-export.php" class="btn btn-outline-primary">
                                    <i class="fas fa-download me-1"></i>Export CSV
                                </a>
                            </div>
                    </div>
                </div>

                <?php if (isset($error)): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i><?= $error ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <div class="row mb-4 stats-row">
                    <div class="col-6 col-md-6 col-xl-3 mb-3">
                        <div class="stats-card primary h-100">
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1">
                                    <h6 class="text-muted mb-2">Total Events</h6>
                                    <h3 class="mb-0"><?= count($participantData) ?></h3>
                                    <small class="text-success">
                                        <i class="fas fa-arrow-up"></i> 12% from last month
                                    </small>
                                </div>
                                <div class="ms-3">
                                    <i class="fas fa-calendar fa-2x text-primary"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-md-6 col-xl-3 mb-3">
                        <div class="stats-card success h-100">
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1">
                                    <h6 class="text-muted mb-2">Total Participants</h6>
                                    <h3 class="mb-0"><?= array_sum(array_column($participantData, 'participant_count')) ?></h3>
                                    <small class="text-success">
                                        <i class="fas fa-arrow-up"></i> 8% from last month
                                    </small>
                                </div>
                                <div class="ms-3">
                                    <i class="fas fa-users fa-2x text-success"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-md-6 col-xl-3 mb-3">
                        <div class="stats-card warning h-100">
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1">
                                    <h6 class="text-muted mb-2">Avg Participants</h6>
                                    <h3 class="mb-0">
                                        <?= count($participantData) > 0 ? round(array_sum(array_column($participantData, 'participant_count')) / count($participantData)) : 0 ?>
                                    </h3>
                                    <small class="text-warning">
                                        <i class="fas fa-minus"></i> No change
                                    </small>
                                </div>
                                <div class="ms-3">
                                    <i class="fas fa-chart-line fa-2x text-warning"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-md-6 col-xl-3 mb-3">
                        <div class="stats-card info h-100">
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1">
                                    <h6 class="text-muted mb-2">Active Categories</h6>
                                    <h3 class="mb-0"><?= count(array_filter($categoryData, fn($cat) => $cat['event_count'] > 0)) ?></h3>
                                    <small class="text-info">
                                        <i class="fas fa-tag"></i> Most popular
                                    </small>
                                </div>
                                <div class="ms-3">
                                    <i class="fas fa-tags fa-2x text-info"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-8 mb-4">
                        <div class="chart-container">
                            <h5 class="mb-4">
                                <i class="fas fa-chart-bar me-2"></i>Participants per Event
                            </h5>
                            <canvas id="participantsChart"></canvas>
                        </div>
                    </div>

                    <div class="col-lg-4 mb-4">
                        <div class="chart-container">
                            <h5 class="mb-4">
                                <i class="fas fa-chart-pie me-2"></i>Event Categories
                            </h5>
                            <canvas id="categoryChart"></canvas>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 mb-4">
                        <div class="chart-container">
                            <h5 class="mb-4">
                                <i class="fas fa-chart-line me-2"></i>Events per Month (Last 12 Months)
                            </h5>
                            <canvas id="monthlyChart"></canvas>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="chart-container">
                            <h5 class="mb-4">
                                <i class="fas fa-trophy me-2"></i>Top Performing Events
                            </h5>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Event Title</th>
                                            <th class="d-none d-sm-table-cell">Category</th>
                                            <th>Participants</th>
                                            <th class="d-none d-sm-table-cell">Date</th>
                                            <th class="d-none d-sm-table-cell">Performance</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach (array_slice($participantData, 0, 10) as $event): ?>
                                            <tr>
                                                <td><?= $event['title'] ?></td>
                                                <td class="d-none d-sm-table-cell"><span class="badge bg-primary"><?= $event['category'] ?? 'No Category' ?></span></td>
                                                <td>
                                                    <strong><?= $event['participant_count'] ?></strong>
                                                        <div class="progress" style="height: 4px;">
                                                            <div class="progress-bar" style="width: <?= min(100, ($event['participant_count'] / $maxParticipants) * 100) ?>%"></div>
                                                        </div>
                                                </td>
                                                <td class="d-none d-sm-table-cell"><?= date('M d, Y') ?></td>
                                                <td class="d-none d-sm-table-cell">
                                                    <span class="badge bg-success">Excellent</span>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= asset_url('assets/js/chart-animate.js') ?>"></script>
    <script>
        const participantData = <?= json_encode($participantData) ?>;
        const monthlyData = <?= json_encode($monthlyData) ?>;
        const categoryData = <?= json_encode($categoryData) ?>;
        const participantsCtx = document.getElementById('participantsChart').getContext('2d');
        const participantsChart = new Chart(participantsCtx, {
            type: 'bar',
            data: {
                labels: participantData.map(e => e.title.length > 20 ? e.title.substring(0, 20) + '...' : e.title),
                datasets: [{
                    label: 'Number of Participants',
                    data: participantData.map(e => e.participant_count),
                    backgroundColor: 'rgba(102, 126, 234, 0.8)',
                    borderColor: 'rgba(102, 126, 234, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Number of Participants'
                        }
                        ,
                        ticks: {
                            stepSize: 1,
                            precision: 0
                        }
                    },
                    x: {
                        title: {
                            display: true,
                            text: 'Events'
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
        if (typeof animateChartOnVisible === 'function') animateChartOnVisible(document.getElementById('participantsChart'), participantsChart);

        const categoryCtx = document.getElementById('categoryChart').getContext('2d');
        const categoryChart = new Chart(categoryCtx, {
            type: 'doughnut',
            data: {
                labels: categoryData.map(c => c.name),
                datasets: [{
                    data: categoryData.map(c => c.event_count),
                    backgroundColor: categoryData.map(c => c.color),
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
        if (typeof animateChartOnVisible === 'function') animateChartOnVisible(document.getElementById('categoryChart'), categoryChart);

        const monthlyCtx = document.getElementById('monthlyChart').getContext('2d');
        const monthlyChart = new Chart(monthlyCtx, {
            type: 'line',
            data: {
                labels: monthlyData.map(m => {
                    const date = new Date(m.month + '-01');
                    return date.toLocaleDateString('en-US', { month: 'short', year: 'numeric' });
                }),
                datasets: [{
                    label: 'Number of Events',
                    data: monthlyData.map(m => m.event_count),
                    borderColor: 'rgba(102, 126, 234, 1)',
                    backgroundColor: 'rgba(102, 126, 234, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Number of Events'
                        }
                        ,
                        ticks: {
                            stepSize: 1,
                            precision: 0
                        }
                    },
                    x: {
                        title: {
                            display: true,
                            text: 'Month'
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
        if (typeof animateChartOnVisible === 'function') animateChartOnVisible(document.getElementById('monthlyChart'), monthlyChart);


        function refreshCharts() {
            location.reload();
        }
    </script>
    
    <?php include __DIR__ . '/../partials/footer.php'; ?>
</body>
</html>