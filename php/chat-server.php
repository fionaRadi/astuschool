<?php
// Ce fichier doit être exécuté en ligne de commande : php chat-server.php
// Nécessite l'installation de Ratchet : composer require cboden/ratchet

use Ratchet\MessageComponentInterface;
use Ratchet\ConnectionInterface;
use Ratchet\Server\IoServer;
use Ratchet\Http\HttpServer;
use Ratchet\WebSocket\WsServer;

$autoloadPath = dirname(__DIR__) . '/vendor/autoload.php';

if (!file_exists($autoloadPath)) {
    die("ERREUR : Le fichier autoload.php est introuvable.\n" . 
        "Chemin cherché : $autoloadPath\n");
}

require $autoloadPath;

class Chat implements MessageComponentInterface {
    protected $clients;

    public function __construct() {
        $this->clients = new \SplObjectStorage;
    }

    public function onOpen(ConnectionInterface $conn) {
        // Stocker la nouvelle connexion
        $this->clients->attach($conn);
        echo "Nouvelle connexion ! ({$conn->$_SESSION['user_id']})\n";
    }

    public function onMessage(ConnectionInterface $from, $msg) {
        // Lorsqu'un message est reçu, on le diffuse à tous les clients connectés
        // Le client JS filtrera si le message le concerne ou non
        
        $data = json_decode($msg, true);
        $type = isset($data['type']) ? $data['type'] : 'unknown';
        
        echo "Message reçu ({$type}) : $msg\n";
        
        foreach ($this->clients as $client) {
            // Diffusion à tous les clients (Broadcast).
            // Les clients JS filtrent les messages qui ne les concernent pas 
            // en vérifiant les IDs (dest_id, target_id, etc.)
            $client->send($msg);
        }
    }

    public function onClose(ConnectionInterface $conn) {
        $this->clients->detach($conn);
        echo "Connexion {$conn->$_SESSION['user_id']} fermée\n";
    }

    public function onError(ConnectionInterface $conn, \Exception $e) {
        echo "Erreur : {$e->getMessage()}\n";
        $conn->close();
    }
}

// Démarrage du serveur sur le port 8080
$server = IoServer::factory(
    new HttpServer(
        new WsServer(
            new Chat()
        )
    ),
    8080
);

echo "Serveur WebSocket démarré sur le port 8080...\n";
$server->run();