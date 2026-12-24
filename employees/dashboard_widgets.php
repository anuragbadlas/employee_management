<?php
// Prepare chart arrays for JavaScript from the PDO query results in index.php
$month_labels    = [];
$active_counts   = [];
$inactive_counts = [];

foreach ($monthly_rows as $row) {
    $month_labels[]    = $row['month_label'];
    $active_counts[]   = (int)$row['active_count'];
    $inactive_counts[] = (int)$row['inactive_count'];
}

$dept_labels = [];
$dept_counts = [];

foreach ($dept_chart_rows as $row) {
    $dept_labels[] = $row['dept_name'];
    $dept_counts[] = (int)$row['emp_count'];
}
?>

<!-- Row 2: Two side-by-side Chart.js cards (~65% / ~35%) -->
<section class="charts-grid">
    <div class="widget-card">
        <h3 class="widget-title">Monthly Active vs Inactive</h3>
        <div class="chart-box">
            <canvas id="monthlyChart"></canvas>
        </div>
    </div>

    <div class="widget-card">
        <h3 class="widget-title">Department Distribution</h3>
        <div class="chart-box">
            <canvas id="deptChart"></canvas>
        </div>
    </div>
</section>

<!-- Row 3: Live Activity Feed -->
<section class="widget-card">
    <h3 class="widget-title">Live Activity Feed</h3>
    <?php if (empty($activity_logs)): ?>
        <p class="activity-empty">No recent activity recorded yet.</p>
    <?php else: ?>
        <ul class="activity-list">
            <?php foreach ($activity_logs as $log): ?>
                <li class="activity-item">
                    <span class="activity-dot" aria-hidden="true"></span>
                    <span class="activity-msg"><?= htmlspecialchars($log['message'], ENT_QUOTES, 'UTF-8') ?></span>
                    <span class="activity-time"><?= htmlspecialchars($log['created_at'], ENT_QUOTES, 'UTF-8') ?></span>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Pass PHP chart arrays safely into JavaScript
    const monthLabels    = <?= json_encode($month_labels, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
    const activeCounts   = <?= json_encode($active_counts) ?>;
    const inactiveCounts = <?= json_encode($inactive_counts) ?>;

    const deptLabels = <?= json_encode($dept_labels, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
    const deptCounts = <?= json_encode($dept_counts) ?>;

    // 1. Monthly Active vs Inactive Bar Chart
    const monthlyCtx = document.getElementById('monthlyChart');
    if (monthlyCtx) {
        new Chart(monthlyCtx, {
            type: 'bar',
            data: {
                labels: monthLabels,
                datasets: [
                    {
                        label: 'Active',
                        data: activeCounts,
                        backgroundColor: '#16a34a',
                        borderRadius: 6
                    },
                    {
                        label: 'Inactive',
                        data: inactiveCounts,
                        backgroundColor: '#dc2626',
                        borderRadius: 6
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0 }
                    }
                }
            }
        });
    }

    // 2. Department Distribution Doughnut Chart
    const deptCtx = document.getElementById('deptChart');
    if (deptCtx) {
        new Chart(deptCtx, {
            type: 'doughnut',
            data: {
                labels: deptLabels,
                datasets: [{
                    data: deptCounts,
                    backgroundColor: ['#4f46e5', '#16a34a', '#f59e0b', '#06b6d4', '#ec4899', '#8b5cf6']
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
</script>
