 <?php
 require_once __DIR__ . '/../../helpers.php';


 //* active formate
 function is_active($route)
{
    $current = $_GET['url'] ?? '';
    return $current === $route ? 'active' : '';
}


?>
 
 <!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Login - CMS PDO System</title>
    <!-- Bootstrap CSS -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
        rel="stylesheet">
</head>

<body>
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">CMS PDO System</a>
            <button
                class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav"
                aria-controls="navbarNav"
                aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div
                class="collapse navbar-collapse"
                id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link <?= is_active("home") ?>" aria-current="page" href="<?= base_url("home") ?>">Home</a>
                    </li>

                    <?php if(isLoggedIn()): ?>

                    <li class="nav-item">
                        <a class="nav-link <?= is_active("admin") ?>" href="<?= base_url('dashboard') ?>">Admin</a>
                    </li>

                    <?php endif;  ?>

                    <li class="nav-item">
                        <a class="nav-link <?= is_active("about") ?>" href="<?= base_url("about") ?>">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= is_active("contact") ?>" href="<?= base_url("contact") ?>">Contact</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= is_active("user/login") ?>" href="<?= base_url("user/login") ?>">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= is_active("user/register") ?>" href="<?= base_url("user/register") ?>">Register</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>