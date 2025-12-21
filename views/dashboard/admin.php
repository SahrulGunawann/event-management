<?php
// Admin dashboard overview with totals and status pie chart
?>

<!-- Statistics Cards -->
<div class="row mb-4 stats-row">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card primary">
            <div class="d-flex align-items-center">
                <div class="flex-grow-1">
                    <h6 class="text-muted mb-2">Total Events</h6>
                    <h3 class="mb-0"><?= intval($total_events_count ?? 0) ?></h3>
                    <small class="text-success">
                        <i class="fas fa-arrow-up"></i> Active events
                    </small>
                </div>
                <div class="ms-3">
                    <i class="fas fa-calendar fa-2x text-primary"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card success">
            <div class="d-flex align-items-center">
                <div class="flex-grow-1">
                    <h6 class="text-muted mb-2">Categories</h6>
                    <h3 class="mb-0"><?= intval($total_categories_count ?? 0) ?></h3>
                    <small class="text-success">
                        <i class="fas fa-check"></i> Available
                    </small>
                </div>
                <div class="ms-3">
                    <i class="fas fa-tags fa-2x text-success"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card warning">
            <div class="d-flex align-items-center">
                <div class="flex-grow-1">
                    <h6 class="text-muted mb-2">My Registrations</h6>
                    <h3 class="mb-0"><?= intval($my_registered_count ?? 0) ?></h3>
                    <small class="text-warning">
                        <i class="fas fa-user-check"></i> Active
                    </small>
                </div>
                <div class="ms-3">
                    <i class="fas fa-user-check fa-2x text-warning"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card info">
            <div class="d-flex align-items-center">
                <div class="flex-grow-1">
                    <h6 class="text-muted mb-2">Your Role</h6>
                    <h3 class="mb-0"><?= htmlspecialchars(ucfirst($role ?? 'user')) ?></h3>
                    <small class="text-info">
                        <i class="fas fa-user"></i> Access level
                    </small>
                </div>
                <div class="ms-3">
                    <i class="fas fa-user-shield fa-2x text-info"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
  // Build upcoming events (next by start_date) limited to 5
  $upcoming_events = [];
  $events_by_date = []; // Map of dates to events
  if (!empty($all_events) && is_array($all_events)) {
      $nowTs = time();
      foreach ($all_events as $ev) {
          $startTs = !empty($ev['start_date']) ? strtotime($ev['start_date']) : null;
          $endTs   = !empty($ev['end_date']) ? strtotime($ev['end_date']) : null;
          $isFuture = $startTs && $startTs >= $nowTs;
          $isOngoing = $startTs && $startTs <= $nowTs && ($endTs === null || $endTs >= $nowTs);
          if ($isFuture || $isOngoing) {
              $upcoming_events[] = $ev;
              // Add to events by date
              if ($startTs) {
                  $dateKey = date('Y-m-d', $startTs);
                  if (!isset($events_by_date[$dateKey])) {
                      $events_by_date[$dateKey] = [];
                  }
                  $events_by_date[$dateKey][] = $ev;
              }
          }
      }
      usort($upcoming_events, function($a, $b){
          $aTs = !empty($a['start_date']) ? strtotime($a['start_date']) : PHP_INT_MAX;
          $bTs = !empty($b['start_date']) ? strtotime($b['start_date']) : PHP_INT_MAX;
          return $aTs <=> $bTs;
      });
      $upcoming_events = array_slice($upcoming_events, 0, 5);
  }
?>

<!-- Charts Row -->
<div class="row mb-4">
    <div class="col-md-6">
        <div class="chart-container">
            <h5 class="mb-3">My Event Status</h5>
            <?php 
            $event_status_data = [
                intval($status_breakdown['registered'] ?? 0),
                intval($status_breakdown['ongoing'] ?? 0),
                intval($status_breakdown['attended'] ?? 0)
            ];
            $has_status_data = array_sum($event_status_data) > 0;
            ?>
            <?php if ($has_status_data): ?>
                <canvas id="eventStatusChart"></canvas>
            <?php else: ?>
                <div class="no-data">
                    <i class="fas fa-chart-pie fa-3x mb-3"></i>
                    <p>No event data available</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <div class="col-md-6">
        <div class="chart-container">
            <h5 class="mb-3">Event Categories</h5>
            <?php 
            $category_data = array_slice($categories ?? [], 0, 5);
            $has_category_data = !empty($category_data);
            ?>
            <?php if ($has_category_data): ?>
                <canvas id="categoryChart"></canvas>
            <?php else: ?>
                <div class="no-data">
                    <i class="fas fa-tags fa-3x mb-3"></i>
                    <p>No categories available</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Upcoming Events and Calendar -->
<div class="row mb-4 align-items-stretch">
    <div class="col-lg-6 mb-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex flex-column">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="mb-0">Upcoming Events</h4>
                    <a href="events.php" class="btn btn-sm btn-outline-primary">
                        <i class="fas fa-arrow-right me-1"></i>View All
                    </a>
                </div>
                
                <?php if (empty($upcoming_events)): ?>
                    <div class="text-center py-5 flex-grow-1 d-flex flex-column justify-content-center">
                        <i class="fas fa-calendar-times fa-4x text-muted mb-3"></i>
                        <h5 class="text-muted">No upcoming events</h5>
                        <p class="text-muted">Check back later for new events!</p>
                    </div>
                <?php else: ?>
                    <div class="row flex-grow-1 align-items-stretch">
                        <?php foreach (array_slice($upcoming_events, 0, 2) as $event): ?>
                            <div class="col-md-6 mb-4 d-flex">
                                <div class="card event-card w-100 h-100">
                                    <div class="event-image position-relative">
                                        <i class="fas fa-calendar-alt"></i>
                                        <span class="category-badge" style="background-color: <?= $event['category_color'] ?? '#007bff' ?>; color: white;">
                                            <?= htmlspecialchars($event['category_name'] ?? 'Event') ?>
                                        </span>
                                    </div>
                                    <div class="card-body d-flex flex-column">
                                        <h6 class="card-title mb-2"><?= htmlspecialchars($event['title'] ?? 'Untitled Event') ?></h6>
                                        <p class="card-text text-muted small mb-2">
                                            <i class="fas fa-map-marker-alt me-1"></i><?= htmlspecialchars($event['location'] ?? 'Location TBD') ?>
                                        </p>
                                        <p class="card-text flex-grow-1">
                                            <?= strlen($event['description'] ?? '') > 80 ? substr($event['description'], 0, 80) . '...' : ($event['description'] ?? 'No description available') ?>
                                        </p>
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <small class="text-muted">
                                                <i class="fas fa-users me-1"></i><?= $event['participant_count'] ?? 0 ?> / <?= $event['max_participants'] ?? '∞' ?>
                                            </small>
                                            <small class="text-muted">
                                                <i class="fas fa-clock me-1"></i><?= !empty($event['start_date']) ? date('M d, H:i', strtotime($event['start_date'])) : 'TBA' ?>
                                            </small>
                                        </div>
                                        <a href="event-view.php?id=<?= $event['id'] ?? '' ?>" class="btn btn-primary btn-sm w-100 mt-auto">
                                            View Details
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="col-lg-6 mb-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-3 d-flex flex-column">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="mb-0">Calendar</h4>
                </div>
                <div id="miniCalendar" class="flex-grow-1 d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <button class="btn btn-sm btn-outline-secondary" id="calPrev">
                            <i class="fas fa-chevron-left"></i>
                        </button>
                        <div class="fw-bold text-center flex-grow-1" id="calTitle" style="font-size: 1.1rem;"></div>
                        <button class="btn btn-sm btn-outline-secondary" id="calNext">
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    </div>
                    <div class="calendar-grid flex-grow-1">
                        <table class="table table-sm mb-0 h-100" id="calGrid" style="border: none;">
                            <thead>
                                <tr>
                                    <th class="text-center py-2 text-muted" style="font-size: 0.85rem; border: none;">Sun</th>
                                    <th class="text-center py-2 text-muted" style="font-size: 0.85rem; border: none;">Mon</th>
                                    <th class="text-center py-2 text-muted" style="font-size: 0.85rem; border: none;">Tue</th>
                                    <th class="text-center py-2 text-muted" style="font-size: 0.85rem; border: none;">Wed</th>
                                    <th class="text-center py-2 text-muted" style="font-size: 0.85rem; border: none;">Thu</th>
                                    <th class="text-center py-2 text-muted" style="font-size: 0.85rem; border: none;">Fri</th>
                                    <th class="text-center py-2 text-muted" style="font-size: 0.85rem; border: none;">Sat</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Event Details Modal -->
<div class="modal fade" id="eventDetailsModal" tabindex="-1" aria-labelledby="eventDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="eventDetailsModalLabel">Events on <span id="modalDate"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="eventDetailsBody">
                <!-- Events will be populated here -->
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  // Event Status Chart
  (function(){
    const eventStatusCtx = document.getElementById('eventStatusChart');
    if (eventStatusCtx) {
        const statusData = <?= json_encode($event_status_data ?? [0, 0, 0]) ?>;
        const hasData = statusData.some(val => val > 0);
        
        if (hasData) {
            new Chart(eventStatusCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Registered', 'Ongoing', 'Attended'],
                    datasets: [{
                        data: statusData,
                        backgroundColor: ['#007bff', '#28a745', '#17a2b8'],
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
        }
    }

    // Category Chart
    const categoryCtx = document.getElementById('categoryChart');
    if (categoryCtx) {
        const categoryData = <?= json_encode(array_map(function($cat) {
            return [
                $cat['name'] ?? 'Unknown',
                $cat['event_count'] ?? 0,
                $cat['color'] ?? '#007bff'
            ];
        }, $category_data ?? [])) ?>;
        const hasData = categoryData.some(val => val[1] > 0);
        
        if (hasData) {
            new Chart(categoryCtx, {
                type: 'bar',
                data: {
                    labels: categoryData.map(c => c[0]),
                    datasets: [{
                        label: 'Events per Category',
                        data: categoryData.map(c => c[1]),
                        backgroundColor: categoryData.map(c => c[2]),
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1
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
        }
    }
    
    // Calendar with event indicators
    (function() {
        try {
            const titleEl = document.getElementById('calTitle');
            const gridBody = document.querySelector('#calGrid tbody');
            const btnPrev = document.getElementById('calPrev');
            const btnNext = document.getElementById('calNext');
            const eventDetailsModal = document.getElementById('eventDetailsModal');
            
            console.log('Calendar elements:', { titleEl, gridBody, btnPrev, btnNext, eventDetailsModal });
            
            if (!titleEl || !gridBody || !btnPrev || !btnNext) {
                console.error('Calendar: Missing required elements');
                return;
            }
            
            // Events data from server
            const eventsData = <?= json_encode($events_by_date) ?>;
            console.log('Events data loaded:', eventsData);
            
            let bsModal = null;
            // Guard bootstrap availability so calendar tetap jalan meski bootstrap JS belum siap
            if (typeof bootstrap !== 'undefined' && eventDetailsModal) {
                bsModal = new bootstrap.Modal(eventDetailsModal, {});
            }

            function ensureModalReady() {
                if (!bsModal && typeof bootstrap !== 'undefined' && eventDetailsModal) {
                    bsModal = new bootstrap.Modal(eventDetailsModal, {});
                }
                return !!bsModal;
            }
            
            let viewDate = new Date();

            function render() {
                try {
                    const year = viewDate.getFullYear();
                    const month = viewDate.getMonth();
                    const first = new Date(year, month, 1);
                    const startDay = first.getDay();
                    const daysInMonth = new Date(year, month + 1, 0).getDate();

                    titleEl.textContent = first.toLocaleString('en-US', { month: 'long', year: 'numeric' });
                    
                    // Create fragment for better performance
                    const fragment = document.createDocumentFragment();
                    
                    let day = 1;
                    
                    for (let week = 0; week < 6; week++) {
                        const tr = document.createElement('tr');
                        
                        for (let dow = 0; dow < 7; dow++) {
                            const td = document.createElement('td');
                            td.style.minWidth = '45px';
                            td.style.height = '60px';
                            td.style.padding = '4px';
                            td.style.border = '1px solid #e9ecef';
                            td.style.backgroundColor = '#f8f9fa';
                            td.style.textAlign = 'center';
                            td.style.verticalAlign = 'top';
                            
                            const isBeforeMonth = week === 0 && dow < startDay;
                            const isAfterMonth = day > daysInMonth;
                            
                            if (!isBeforeMonth && !isAfterMonth) {
                                const today = new Date();
                                const isToday = day === today.getDate() && month === today.getMonth() && year === today.getFullYear();
                                const dateStr = year + '-' + String(month + 1).padStart(2, '0') + '-' + String(day).padStart(2, '0');
                                const hasEvents = eventsData[dateStr] && eventsData[dateStr].length > 0;
                                
                                td.style.backgroundColor = isToday ? '#007bff' : '#fff';
                                td.style.cursor = hasEvents ? 'pointer' : 'default';
                                
                                // Day number
                                const daySpan = document.createElement('div');
                                daySpan.textContent = day;
                                daySpan.style.fontWeight = isToday ? 'bold' : 'normal';
                                daySpan.style.color = isToday ? 'white' : '#333';
                                daySpan.style.fontSize = '0.95rem';
                                daySpan.style.marginBottom = hasEvents ? '3px' : '0';
                                td.appendChild(daySpan);
                                
                                // Event indicator dot
                                if (hasEvents) {
                                    const dot = document.createElement('div');
                                    dot.style.width = '6px';
                                    dot.style.height = '6px';
                                    dot.style.backgroundColor = '#dc3545';
                                    dot.style.borderRadius = '50%';
                                    dot.style.margin = '0 auto';
                                    td.appendChild(dot);
                                    
                                    (function(ds, isT) {
                                        td.addEventListener('click', function() {
                                            showEventsModal(ds);
                                        });
                                        
                                        td.addEventListener('mouseenter', function() {
                                            if (!isT) this.style.backgroundColor = '#e7f3ff';
                                        });
                                        
                                        td.addEventListener('mouseleave', function() {
                                            if (!isT) this.style.backgroundColor = '#fff';
                                        });
                                    })(dateStr, isToday);
                                }
                                
                                day++;
                            }
                            
                            tr.appendChild(td);
                        }
                        
                        fragment.appendChild(tr);
                        if (day > daysInMonth) break;
                    }
                    
                    gridBody.innerHTML = '';
                    gridBody.appendChild(fragment);
                    console.log('Calendar rendered with ' + (day - 1) + ' days');
                } catch (e) {
                    console.error('Error in render():', e);
                }
            }
            
            function showEventsModal(dateStr) {
                if (!ensureModalReady()) {
                    console.warn('Bootstrap modal belum siap, tidak bisa menampilkan detail event.');
                    return;
                }
                
                const events = eventsData[dateStr] || [];
                if (events.length === 0) return;
                
                const date = new Date(dateStr + 'T00:00:00');
                document.getElementById('modalDate').textContent = date.toLocaleDateString('en-US', { 
                    weekday: 'long',
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric'
                });
                
                let html = '<div class="event-list">';
                events.forEach(event => {
                    const startTime = event.start_date ? 
                        new Date(event.start_date).toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' }) : 
                        'TBA';
                    html += '<div class="mb-3 pb-3 border-bottom">' +
                        '<a href="event-view.php?id=' + event.id + '" class="text-decoration-none">' +
                        '<h6 class="text-primary mb-1">' + escapeHtml(event.title) + '</h6>' +
                        '</a>' +
                        '<small class="text-dark">' +
                        '<i class="fas fa-clock me-1"></i>' + startTime +
                        '</small>' +
                        '</div>';
                });
                html += '</div>';
                
                document.getElementById('eventDetailsBody').innerHTML = html;
                bsModal.show();
            }
            
            function escapeHtml(text) {
                const div = document.createElement('div');
                div.textContent = text;
                return div.innerHTML;
            }
            
            btnPrev.addEventListener('click', function() {
                viewDate.setMonth(viewDate.getMonth() - 1);
                render();
            });
            
            btnNext.addEventListener('click', function() {
                viewDate.setMonth(viewDate.getMonth() + 1);
                render();
            });
            
            // Initial render
            render();
            console.log('Calendar initialized successfully');
        } catch (error) {
            console.error('Calendar initialization error:', error);
        }
    })();
  })();
</script>

<style>
.chart-container {
    background: white;
    border-radius: 15px;
    padding: 1.5rem;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    margin-bottom: 2rem;
    height: 380px;
}
.chart-container canvas {
    max-height: 320px !important;
}
.no-data {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    height: 200px;
    color: #6c757d;
}
.event-card {
    border: none;
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    transition: transform 0.3s;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    height: 100%;
}
.event-card:hover {
    transform: translateY(-5px);
}
.event-image {
    height: 150px;
    background: linear-gradient(135deg, #2b6cb0 0%, #60a5fa 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 2rem;
}
.category-badge {
    position: absolute;
    top: 10px;
    right: 10px;
    border-radius: 20px;
    padding: 5px 15px;
    font-size: 0.8rem;
    font-weight: 600;
}
.calendar-grid {
    margin-top: 0;
}
.calendar-grid table {
    margin-bottom: 0;
}
.calendar-grid thead th {
    font-size: 0.85rem;
    font-weight: 600;
}
.calendar-grid tbody td {
    transition: background-color 0.2s ease;
    vertical-align: top;
    word-break: break-word;
    overflow-wrap: break-word;
}
.event-list {
    max-height: 400px;
    overflow-y: auto;
}
.event-list .border-bottom:last-child {
    border-bottom: none !important;
}
</style>