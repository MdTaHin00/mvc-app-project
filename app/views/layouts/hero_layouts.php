
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Page</title>
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
</head>
<body class="index">
<nav>

  <?php  require_once views_path('partials/indexNavbar.php')?>

</nav>
<div class="container">
<div class="hero">
    <div class="hero-content">
        <h1>Welcome to our PHP <?= $title ?></h1>
        <p>Securely login and manage your account with us</p>
        <div class="hero-buttons">
            <a class="btn" href="<?= base_url("user/login") ?>">Login</a>
            <a class="btn" href="<?= base_url("user/register") ?>">Register</a>
        </div>
    </div>
</div>
</div>
    
</body>
</html>