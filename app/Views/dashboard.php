<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<?php
$activePercent = $total_courses > 0 ? round(($active_courses / $total_courses) * 100) : 0;
$inactivePercent = $total_courses > 0 ? round(($inactive_courses / $total_courses) * 100) : 0;
?>

<div class="dashboard-toolbar d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <p class="subtext mb-0">Overview of courses, departments, and semester distribution.</p>
        <?php if (!empty($last_added)): ?>
            <p class="subtext mt-2 mb-0"><strong>Last added:</strong> <?= esc($last_added) ?></p>
        <?php endif; ?>
    </div>

    <div class="d-flex flex-wrap gap-3">
        <a href="<?= base_url('courses/create') ?>" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Create Course
        </a>
        <a href="<?= base_url('courses') ?>" class="btn btn-light">
            <i class="fas fa-table-list me-2"></i>View Courses
        </a>
    </div>
</div>

<div class="metric-grid mb-4">
    <div style="grid-column: span 4;">
        <div class="metric-card metric-card-total h-100">
            <div class="metric-icon"><i class="fas fa-layer-group"></i></div>
            <p class="metric-value"><?= esc((string) $total_courses) ?></p>
            <p class="metric-label">Total courses</p>
            <div class="metric-progress"><span style="width: 100%;"></span></div>
        </div>
    </div>
    <div style="grid-column: span 4;">
        <div class="metric-card metric-card-active h-100">
            <div class="metric-icon" style="background: rgba(24, 157, 108, 0.14);"><i class="fas fa-circle-check"></i></div>
            <p class="metric-value"><?= esc((string) $active_courses) ?></p>
            <p class="metric-label">Active courses</p>
            <div class="metric-progress"><span style="width: <?= $activePercent ?>%; background: linear-gradient(90deg, #189d6c, #45d39a);"></span></div>
        </div>
    </div>
    <div style="grid-column: span 4;">
        <div class="metric-card metric-card-inactive h-100">
            <div class="metric-icon" style="background: rgba(223, 90, 71, 0.14);"><i class="fas fa-circle-pause"></i></div>
            <p class="metric-value"><?= esc((string) $inactive_courses) ?></p>
            <p class="metric-label">Inactive courses</p>
            <div class="metric-progress"><span style="width: <?= $inactivePercent ?>%; background: linear-gradient(90deg, #df5a47, #ff9770);"></span></div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="panel dashboard-visual-panel h-100">
            <div class="section-title">
                <div>
                    <h2>Department distribution</h2>
                    <p>Department share across the current catalog.</p>
                </div>
            </div>
            <div class="chart-wrap chart-wrap-glow">
                <canvas id="deptChart"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="panel dashboard-visual-panel h-100">
            <div class="section-title">
                <div>
                    <h2>Semester distribution</h2>
                    <p>How courses are spread across semesters.</p>
                </div>
            </div>
            <div class="chart-wrap chart-wrap-glow">
                <canvas id="semChart"></canvas>
            </div>
        </div>
    </div>
</div>

<script>
    const departmentLabels = <?= json_encode($dept_labels) ?>;
    const departmentCounts = <?= json_encode($dept_counts) ?>;
    const semesterLabels = <?= json_encode($sem_labels) ?>;
    const semesterCounts = <?= json_encode($sem_counts) ?>;
    const glowPlugin = {
        id: 'glowPlugin',
        beforeDatasetDraw(chart, args) {
            const { ctx } = chart;
            ctx.save();
            if (chart.config.type === 'doughnut') {
                ctx.shadowColor = 'rgba(255, 122, 89, 0.22)';
                ctx.shadowBlur = 26;
            } else if (chart.config.type === 'bar') {
                ctx.shadowColor = 'rgba(17, 184, 201, 0.18)';
                ctx.shadowBlur = 18;
                ctx.shadowOffsetY = 10;
            }
        },
        afterDatasetDraw(chart) {
            chart.ctx.restore();
        }
    };

    const deptChart = document.getElementById('deptChart');
    if (deptChart) {
        new Chart(deptChart.getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: departmentLabels,
                datasets: [{
                    data: departmentCounts,
                    backgroundColor: ['#ff7b61', '#1fb6cb', '#f4bc47', '#162033', '#6e7af5', '#45d39a', '#ff926f'],
                    borderColor: 'rgba(255, 251, 246, 0.96)',
                    borderWidth: 6,
                    hoverOffset: 14
                }]
            },
            plugins: [glowPlugin],
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '70%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            usePointStyle: true,
                            boxWidth: 10,
                            color: '#5f6980',
                            padding: 18,
                            font: {
                                family: 'Manrope',
                                size: 12,
                                weight: '700'
                            }
                        }
                    }
                }
            }
        });
    }

    const semChart = document.getElementById('semChart');
    if (semChart) {
        new Chart(semChart.getContext('2d'), {
            type: 'bar',
            data: {
                labels: semesterLabels,
                datasets: [{
                    label: 'Courses',
                    data: semesterCounts,
                    borderRadius: 18,
                    borderSkipped: false,
                    backgroundColor: ['#ff7b61', '#ff9757', '#f4bc47', '#7ccc9c', '#24b4c7', '#43a7d2', '#3d84bf', '#162033'],
                    maxBarThickness: 42
                }]
            },
            plugins: [glowPlugin],
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: {
                            color: '#677188',
                            font: {
                                family: 'Manrope',
                                weight: '700'
                            }
                        }
                    },
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(22, 32, 51, 0.07)',
                            drawBorder: false
                        },
                        ticks: {
                            precision: 0,
                            color: '#677188',
                            font: {
                                family: 'Manrope',
                                weight: '700'
                            }
                        }
                    }
                }
            }
        });
    }
</script>

<?= $this->endSection() ?>
