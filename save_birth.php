<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'config/db.php';

require_once 'config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: register.php");
    exit;
}

// Collect and clean form data
$child_name     = trim($_POST['child_name']);
$date_of_birth  = $_POST['date_of_birth'];
$sex            = $_POST['sex'];
$mother_name    = trim($_POST['mother_name']);
$father_name    = trim($_POST['father_name']);
$place_of_birth = trim($_POST['place_of_birth']);
$attending_staff = trim($_POST['attending_staff']);

// Insert with a temporary registry_no, we will update it right after using the new id
$stmt = $pdo->prepare("
    INSERT INTO births (registry_no, child_name, date_of_birth, sex, mother_name, father_name, place_of_birth, attending_staff, status)
    VALUES ('TEMP', :child_name, :dob, :sex, :mother_name, :father_name, :place_of_birth, :attending_staff, 'Pending')
");

$stmt->execute([
    ':child_name'      => $child_name,
    ':dob'             => $date_of_birth,
    ':sex'             => $sex,
    ':mother_name'     => $mother_name,
    ':father_name'     => $father_name,
    ':place_of_birth'  => $place_of_birth,
    ':attending_staff' => $attending_staff,
]);

$newId = $pdo->lastInsertId();

// Build a sequential registry number like 000123 based on the new id
$registryNo = str_pad($newId, 6, '0', STR_PAD_LEFT);

$update = $pdo->prepare("UPDATE births SET registry_no = :registry_no WHERE id = :id");
$update->execute([
    ':registry_no' => $registryNo,
    ':id'          => $newId,
]);

header("Location: register.php?saved=" . urlencode($registryNo));
exit;