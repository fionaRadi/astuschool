<?php
// c:\xampp\htdocs\astuschool\php\app\friend_request.php
session_start();
require_once '../pdo.php';

// Authentication check
if (!isset($_SESSION['user_id'])) {
    header("Location: ../../index.html");
    exit;
}

// Parameter check
if (isset($_GET['action']) && isset($_GET['id']) && is_numeric($_GET['id'])) {
    $db = new Mypdo();
    $myId = $_SESSION['user_id'];
    $targetId = (int)$_GET['id'];
    $action = $_GET['action'];

    // Cannot interact with oneself
    if ($myId === $targetId) {
        header("Location: profil.php");
        exit;
    }

    // Optional check for target user existence
    $targetUser = $db->getUserByID($targetId);
    if (!$targetUser) {
        header("Location: dashboard.php");
        exit;
    }

    switch ($action) {
        case 'add':
            // Send a request
            // Check if they are not already friends and no request exists
            if (!$db->areFriends($myId, $targetId) && $db->isFriendRequest($myId, $targetId) === 0) {
                $db->addFriendRequest($myId, $targetId);
                $db->addNotification($myId, $targetId,'php/app/profil.php?id='.$myId, "nouvelle demande d'ami.");
            }
            break;

        case 'accept':
            // Accept a received request
            // isFriendRequest returns 2 if targetId sent a request to myId
            if ($db->isFriendRequest($myId, $targetId) === 2) {
                $db->acceptFriendRequest($targetId, $myId);
                $db->addNotification($myId, $targetId,'php/app/profil.php?id='.$myId, "a accepté votre demande d'ami.");
            }
            break;

        case 'refuse':
            // Refuse a received request
            if ($db->isFriendRequest($myId, $targetId) === 2) {
                $db->deleteFriendRequest($targetId, $myId);
            }
            break;
            
        case 'cancel':
            if ($db->isFriendRequest($myId, $targetId) === 1) {
                $db->deleteFriendRequest($myId, $targetId);
            }
            break;
        
        case 'delete':
            if ($db->areFriends($myId, $targetId)) {
                $db->deleteFriend($myId, $targetId);
            }
            break;
    }

    // Redirect to target user profile to see state change
    header("Location: profil.php?id=" . $targetId);
    exit;
} else {
    // Missing parameters
    header("Location: dashboard.php");
    exit;
}
