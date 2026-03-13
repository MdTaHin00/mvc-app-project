<?php
 require_once __DIR__ . '/../../helpers.php';




?>

  <ul>
        <li>
            <a  href="<?= base_url("home") ?>">Home</a>
        </li>

        <!-- When the user is logged in -->
        <li>
            <a  href="<?= base_url("dashboard") ?>">Admin</a>
        </li>
        <li>
            <a  href="<?= base_url("logout") ?>">Logout</a>
        </li>

        <!-- When the user is not logged in -->
        <li>
            <a  href="<?= base_url("user/register") ?>">Register</a>
        </li>
        <li>
            <a  href="<?= base_url("user/login") ?>">Login</a>
        </li>
    </ul>