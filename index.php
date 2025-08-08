<?php include "includes/auth.php"; ?>


<?php
include 'db.php';

$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM todos WHERE user_id = $user_id";
$result = mysqli_query($conn, $sql);
?>

<?php include 'includes/header.php'; ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">📝 My ToDo List</h4>
                </div>

                <div class="card-body">

                    <!-- Add Task Form -->
                    <form id="addTaskForm" class="d-flex mb-4">
                        <input type="text" name="title" class="form-control me-2" placeholder="Add a new task..." required>
                        <button type="submit" class="btn btn-success">Add</button>
                    </form>


                    <!-- Task List -->
                    <ul class="list-group">
                        <?php

                        while ($row = mysqli_fetch_assoc($result)): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <?php if ($row['completed']): ?>
                                        <s class="text-muted"><?= htmlspecialchars($row['title']) ?></s>
                                    <?php else: ?>
                                        <?= htmlspecialchars($row['title']) ?>
                                    <?php endif; ?>
                                </div>
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="actions/update.php?id=<?= $row['id'] ?>" class="btn btn-outline-success">✅</a>
                                    <a href="actions/delete.php?id=<?= $row['id'] ?>" class="btn btn-outline-danger" onclick="return confirm('Delete this task?')">❌</a>
                                </div>
                            </li>
                        <?php endwhile; ?>
                    </ul>

                </div>
            </div>
        </div>
    </div>
</div>

<script src="script.js"> </script>
<?php include 'includes/footer.php'; ?>