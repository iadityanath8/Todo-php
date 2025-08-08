<?php
include "includes/auth.php";
include "db.php";

$user_id = $_SESSION['user_id'];

// --- Stats Queries ---
$total_tasks = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM todos WHERE user_id=$user_id"))['total'];
$completed_tasks = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM todos WHERE user_id=$user_id AND completed=1"))['total'];
$pending_tasks = $total_tasks - $completed_tasks;
$completion_rate = $total_tasks > 0 ? round(($completed_tasks / $total_tasks) * 100, 2) : 0;

// --- Last 7 Days Completed ---
$dates = [];
$counts = [];
for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $dates[] = date('M j', strtotime($date));

    $count = mysqli_fetch_assoc(mysqli_query($conn, 
        "SELECT COUNT(*) AS total FROM todos WHERE user_id=$user_id AND completed=1 AND DATE(created_at) = '$date'"
    ))['total'];

    $counts[] = $count;
}

// --- Recent Completed Tasks ---
$recent_tasks = mysqli_query($conn, 
    "SELECT title, created_at FROM todos WHERE user_id=$user_id AND completed=1 ORDER BY created_at DESC LIMIT 5"
);
?>

<?php include "includes/header.php"; ?>

<div class="container py-5">
    <h2 class="mb-4">📊 My Stats</h2>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h5>Total Tasks</h5>
                    <h3><?= $total_tasks ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h5>Completed</h5>
                    <h3><?= $completed_tasks ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h5>Pending</h5>
                    <h3><?= $pending_tasks ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h5>Completion Rate</h5>
                    <h3><?= $completion_rate ?>%</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Productivity Chart -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h5 class="mb-3">Tasks Completed in Last 7 Days</h5>
            <canvas id="productivityChart" height="100"></canvas>
        </div>
    </div>

    <!-- Recent Completed Tasks -->
    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="mb-3">Recent Completed Tasks</h5>
            <?php if (mysqli_num_rows($recent_tasks) > 0): ?>
                <ul class="list-group">
                    <?php while ($task = mysqli_fetch_assoc($recent_tasks)): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <?= htmlspecialchars($task['title']) ?>
                            <small class="text-muted"><?= date('M j, Y', strtotime($task['created_at'])) ?></small>
                        </li>
                    <?php endwhile; ?>
                </ul>
            <?php else: ?>
                <p class="text-muted mb-0">No completed tasks yet.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('productivityChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?= json_encode($dates) ?>,
            datasets: [{
                label: 'Tasks Completed',
                data: <?= json_encode($counts) ?>,
                backgroundColor: 'rgba(54, 162, 235, 0.6)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: { beginAtZero: true, stepSize: 1 }
            }
        }
    });
</script>

<?php include "includes/footer.php"; ?>
