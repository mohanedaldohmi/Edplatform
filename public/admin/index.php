<?php
require_once __DIR__ . '/../../app/bootstrap.php';

if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

include __DIR__ . '/views/dashboard.php';
