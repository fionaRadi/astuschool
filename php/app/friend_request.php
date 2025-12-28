<?php
// c:\xampp\htdocs\astuschool\php\app\friend_request.php
session_start();
require_once '../pdo.php';

// Vérification de l'authentification
if (!isset($_SESSION['user_id'])) {
    header("Location: ../../index.html");
    exit;
}

// Vérification des paramètres
if (isset($_GET['action']) && isset($_GET['id']) && is_numeric($_GET['id'])) {
    $db = new Mypdo();
    $myId = $_SESSION['user_id'];
    $targetId = (int)$_GET['id'];
    $action = $_GET['action'];

    // On ne peut pas interagir avec soi-même
    if ($myId === $targetId) {
        header("Location: profil.php");
        exit;
    }

    // Vérification optionnelle de l'existence de l'utilisateur cible
    $targetUser = $db->getUserByID($targetId);
    if (!$targetUser) {
        header("Location: dashboard.php");
        exit;
    }

    switch ($action) {
        case 'add':
            // Envoyer une demande
            // On vérifie qu'ils ne sont pas déjà amis et qu'aucune demande n'existe
            if (!$db->areFriends($myId, $targetId) && $db->isFriendRequest($myId, $targetId) === 0) {
                $db->addFriendRequest($myId, $targetId);
                $db->addNotification($myId, $targetId,'php/app/profil.php?id='.$myId, "nouvelle demande d'ami.");
            }
            break;

        case 'accept':
            // Accepter une demande reçue
            // isFriendRequest retourne 2 si targetId a envoyé une demande à myId
            if ($db->isFriendRequest($myId, $targetId) === 2) {
                $db->acceptFriendRequest($targetId, $myId);
                $db->addNotification($myId, $targetId,'php/app/profil.php?id='.$myId, "a accepté votre demande d'ami.");
            }
            break;

        case 'refuse':
            // Refuser une demande reçue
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

    // Redirection vers le profil de l'utilisateur cible pour voir le changement d'état
    header("Location: profil.php?id=" . $targetId);
    exit;
} else {
    // Paramètres manquants
    header("Location: dashboard.php");
    exit;
}
