

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">📝 My ToDo App</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent"
            aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarContent">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link active" href="index.php">🏠 Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="stats.php">📊 Stats</a>
                </li>

                <?php if (isset($_SESSION["user_id"])): ?>
                <li class="nav-item">
                    <a class="btn btn-danger ms-2" href="logout.php">🚪 Logout</a>
                </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
