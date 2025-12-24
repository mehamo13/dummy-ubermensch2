<?php
// Shared header include: prints navbar and basic nav/footer styles and loads Bootstrap.
?>
<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-Gtv1K5a3x4+q9Q2I1mE6i5XkYf7x2rR6m3jzZ9l1F6q2t9f3M3Q==" crossorigin="anonymous">
<style>
/* Custom overrides */
.custom-nav { background-color: #0d3b66; }
.custom-nav .nav-link { color:#fff !important; }
.custom-nav .nav-link:hover{ color:#ffdd00 !important; }
.site-footer { background-color:#0d3b66; color:#fff; padding:20px 0; margin-top:40px; }
.site-footer a { color:#ffdd00; }
</style>
<header>
    <nav class="navbar navbar-expand-lg custom-nav">
        <div class="container">
            <a class="navbar-brand text-white" href="/ubermench/index.php">Übermensch</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#siteNav" aria-controls="siteNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
            </button>
            <div class="collapse navbar-collapse" id="siteNav">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="/ubermench/index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="/ubermench/show_students.php">Students</a></li>
                    <li class="nav-item"><a class="nav-link" href="/ubermench/show_providers.php">Providers</a></li>
                    <li class="nav-item"><a class="nav-link" href="/ubermench/show_programs.php">Programs</a></li>
                    <li class="nav-item"><a class="nav-link" href="/ubermench/admin_dashboard.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="/ubermench/login.php">Login</a></li>
                </ul>
            </div>
        </div>
    </nav>
</header>
