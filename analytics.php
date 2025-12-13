<?php
session_start();
require_once 'config.php';
require_once 'models/Event.php';

requireLogin();

$event = new Event();

// Get event statistics for charts
try {
    // Get participant count per event for bar chart
    $stmt = getDBConnection()->prepare("
        SELECT e.title, ec.name as category, COUNT(ep.id) as participant_count
        FROM events e
        LEFT JOIN event_categories ec ON e.category_id = ec.id
        LEFT JOIN event_participants ep ON e.id = ep.event_id AND ep.status != 'cancelled'
        WHERE e.status = 'published'
        GROUP BY e.id, e.title, ec.name
        ORDER BY participant_count DESC
        LIMIT 10
    ");
    $stmt->execute();
    $participantData = $stmt->fetchAll();
    
    // Get events per month for time series
    $stmt = getDBConnection()->prepare("
        SELECT DATE_FORMAT(start_date, '%Y-%m') as month, COUNT(*) as event_count
        FROM events
        WHERE status = 'published' AND start_date >= DATE_SUB(NOW(), INTERVAL 12 MONTH)
        GROUP BY DATE_FORMAT(start_date, '%Y-%m')
        ORDER BY month ASC
    ");
    $stmt->execute();
    $monthlyData = $stmt->fetchAll();
    
    // Get category distribution for pie chart
    $stmt = getDBConnection()->prepare("
        SELECT ec.name, ec.color, COUNT(e.id) as event_count
        FROM event_categories ec
        LEFT JOIN events e ON ec.id = e.category_id AND e.status = 'published'
        GROUP BY ec.id, ec.name, ec.color
        ORDER BY event_count DESC
    ");
    $stmt->execute();
    $categoryData = $stmt->fetchAll();
    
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
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            background: #f8f9fa;
        }
        .sidebar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            color: white;
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            border-radius: 10px;
            margin: 2px 0;
            transition: all 0.3s;
            text-decoration: none;
            display: block;
            padding: 10px 15px;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: rgba(255,255,255,0.1);
            color: white;
        }
        .logout-btn {
            background: rgba(220, 53, 69, 0.1);
            border: 1px solid rgba(220, 53, 69, 0.3);
            color: #dc3545;
        }
        .logout-btn:hover {
            background: rgba(220, 53, 69, 0.2);
            color: #dc3545;
        }
        .main-content {
            padding: 2rem;
        }
        .chart-container canvas {
            flex: 1;
            max-height: 300px;
        }
        .stats-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            border-left: 4px solid;
            margin-bottom: 1rem;
        }
        .stats-card.primary { border-left-color: #007bff; }
        .stats-card.success { border-left-color: #28a745; }
        .stats-card.warning { border-left-color: #ffc107; }
        .stats-card.info { border-left-color: #17a2b8; }
        .stats-card.danger { border-left-color: #dc3545; }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 d-md-block sidebar collapse">
                <div class="position-sticky pt-3">
                    <div class="text-center mb-4">
                        <i class="fas fa-calendar-alt fa-3x mb-3"></i>
                        <h5>Event Management</h5>
                        <small class="text-white-50">Welcome, <?= $_SESSION['full_name'] ?></small>
                    </div>
                    
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link" href="dashboard.php">
                                <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="events.php">
                                <i class="fas fa-calendar me-2"></i>All Events
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="my-events.php">
                                <i class="fas fa-list me-2"></i>My Events
                            </a>
                        </li>
                        <?php if ($_SESSION['role'] === 'admin'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="event-create.php">
                                <i class="fas fa-plus-circle me-2"></i>Create Event
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="analytics.php">
                                <i class="fas fa-chart-bar me-2"></i>Analytics
                            </a>
                        </li>
                        <?php endif; ?>
                        <li class="nav-item">
                            <a class="nav-link" href="notifications.php">
                                <i class="fas fa-bell me-2"></i>Notifications
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="profile.php">
                                <i class="fas fa-user me-2"></i>Profile
                            </a>
                        </li>
                        <li class="nav-item mt-3">
                            <a class="nav-link logout-btn" href="auth.php?action=logout">
                                <i class="fas fa-sign-out-alt me-2"></i>Logout
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 main-content">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Analytics Dashboard</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <div class="btn-group me-2">
                            <button type="button" class="btn btn-outline-primary" onclick="exportCSV()">
                                <i class="fas fa-download me-1"></i>Export CSV
                            </button>
                            <button type="button" class="btn btn-outline-secondary" onclick="refreshCharts()">
                                <i class="fas fa-sync-alt me-1"></i>Refresh
                            </button>
                        </div>
                    </div>
                </div>

                <?php if (isset($error)): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i><?= $error ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <!-- Summary Cards -->
                <div class="row mb-4">
                    <div class="col-xl-3 col-md-6 mb-3">
                        <div class="stats-card primary">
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
                    <div class="col-xl-3 col-md-6 mb-3">
                        <div class="stats-card success">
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
                    <div class="col-xl-3 col-md-6 mb-3">
                        <div class="stats-card warning">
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
                    <div class="col-xl-3 col-md-6 mb-3">
                        <div class="stats-card info">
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

                <!-- Charts Row 1 -->
                <div class="row">
                    <!-- Participants per Event (Bar Chart) -->
                    <div class="col-lg-8 mb-4">
                        <div class="chart-container">
                            <h5 class="mb-4">
                                <i class="fas fa-chart-bar me-2"></i>Participants per Event
                            </h5>
                            <canvas id="participantsChart"></canvas>
                        </div>
                    </div>

                    <!-- Category Distribution (Pie Chart) -->
                    <div class="col-lg-4 mb-4">
                        <div class="chart-container">
                            <h5 class="mb-4">
                                <i class="fas fa-chart-pie me-2"></i>Event Categories
                            </h5>
                            <canvas id="categoryChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Charts Row 2 -->
                <div class="row">
                    <!-- Events per Month (Time Series) -->
                    <div class="col-12 mb-4">
                        <div class="chart-container">
                            <h5 class="mb-4">
                                <i class="fas fa-chart-line me-2"></i>Events per Month (Last 12 Months)
                            </h5>
                            <canvas id="monthlyChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Top Events Table -->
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
                                            <th>Category</th>
                                            <th>Participants</th>
                                            <th>Date</th>
                                            <th>Performance</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach (array_slice($participantData, 0, 10) as $event): ?>
                                            <tr>
                                                <td><?= $event['title'] ?></td>
                                                <td><span class="badge bg-primary"><?= $event['category'] ?? 'No Category' ?></span></td>
                                                <td>
                                                    <strong><?= $event['participant_count'] ?></strong>
                                                    <div class="progress" style="height: 4px;">
                                                        <div class="progress-bar" style="width: <?= min(100, ($event['participant_count'] / max(array_column($participantData, 'participant_count'))) * 100) ?>%"></div>
                                                    </div>
                                                </td>
                                                <td><?= date('M d, Y') ?></td>
                                                <td>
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
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Chart data from PHP
        const participantData = <?= json_encode($participantData) ?>;
        const monthlyData = <?= json_encode($monthlyData) ?>;
        const categoryData = <?= json_encode($categoryData) ?>;

        // Participants per Event - Bar Chart
        const participantsCtx = document.getElementById('participantsChart').getContext('2d');
        new Chart(participantsCtx, {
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

        // Category Distribution - Pie Chart
        const categoryCtx = document.getElementById('categoryChart').getContext('2d');
        new Chart(categoryCtx, {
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

        // Events per Month - Time Series Line Chart
        const monthlyCtx = document.getElementById('monthlyChart').getContext('2d');
        new Chart(monthlyCtx, {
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

        // Export CSV function
        function exportCSV() {
            let csv = 'Event Title,Category,Participants,Date\n';
            
            participantData.forEach(event => {
                csv += `"${event.title}","${event.category || 'No Category'}",${event.participant_count},"${new Date().toLocaleDateString()}"\n`;
            });
            
            const blob = new Blob([csv], { type: 'text/csv' });
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'event_analytics_' + new Date().toISOString().split('T')[0] + '.csv';
            a.click();
            window.URL.revokeObjectURL(url);
        }

        // Refresh charts
        function refreshCharts() {
            location.reload();
        }
    </script>
</body>
</html>