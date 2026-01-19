<?php
session_start();
require_once '../pdo.php';


header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode([]);
    exit;
}

$term = isset($_GET['q']) ? trim($_GET['q']) : '';

if ($term === '') {
    echo json_encode([]);
    exit;
}

$db = new Mypdo();
$results = $db->searchUsersWithStatus($term, $_SESSION['user_id']);

// Add image path to results
foreach ($results as &$user) {
    $user['image_path'] = $db->getImageByUserId($user['user_id']);
}

echo json_encode($results);
?>
