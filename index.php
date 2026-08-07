<?php
require_once 'config/db.php';
$pageTitle = "Dashboard";

// Total registered
$total = $pdo->query("SELECT COUNT(*) FROM births")->fetchColumn();

// This month
$thisMonth = $pdo->query("SELECT COUNT(*) FROM births WHERE MONTH(created_at) = MONTH(CURDATE()) AND YEAR(created_at) = YEAR(CURDATE())")->fetchColumn();

// Pending
$pending = $pdo->query("SELECT COUNT(*) FROM births WHERE status = 'Pending'")->fetchColumn();

include 'includes/header.php';
?>

<div class="mb-4">
    <div class="section-title mb-1">Registry Overview</div>
    <div style="color:#8a8474; font-size:.9rem;">Summary of all births recorded in the system.</div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="panel panel-body text-center">
            <div class="ser