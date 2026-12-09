<?php

require_once __DIR__ . '/../src/ticket.php';
require_once __DIR__ . '/../src/Client.php';
require_once __DIR__ . '/../src/Technicien.php';
require_once __DIR__ . '/../src/Commentaire.php';

$checks = 0;
function check(bool $condition, string $message): void
{
    global $checks;
    if (!$condition) { throw new RuntimeException('ECHEC : ' . $message); }
    $checks++;
    echo '[OK] ' . $message . PHP_EOL;
}

$client = new Client(1, 'Martin', 'Alice', 'alice@example.com');
$technicien = new Technicien(2, 'Dupont', 'Karim', 'karim@example.com', 'Réseau');
$ticket = new Ticket(1, 'Panne réseau', 'Pas de connexion.', 'haute', 'ouvert', $client);
check($ticket->getCreateur() === $client, 'Le ticket référence son créateur.');
check($ticket->getAssignedTechnician() === null, 'Aucun technicien au départ.');
$ticket->assignTo($technicien);
check($ticket->getAssignedTechnician() === $technicien, 'Affectation du technicien.');
$ticket->unassign();
check($ticket->getAssignedTechnician() === null, 'Désaffectation du technicien.');
$ticket->assignTo($technicien);
$comment1 = new Commentaire('Le problème est toujours présent.', $client);
$comment2 = new Commentaire('Je prends le ticket.', $technicien);
$ticket->addComment($comment1);
$ticket->addComment($comment2);
check(count($ticket->getComments()) === 2, 'Le ticket contient plusieurs commentaires.');
check($client instanceof Utilisateur, 'Client hérite de Utilisateur.');
check($technicien instanceof Utilisateur, 'Technicien hérite de Utilisateur.');
check($client->getRole() === 'Client', 'Le rôle du client est correct.');
check($technicien->getRole() === 'Technicien', 'Le rôle du technicien est correct.');
check($technicien->getSpecialite() === 'Réseau', 'La spécialité du technicien est accessible.');
check($ticket instanceof NotifiableInterface, 'Ticket implémente NotifiableInterface.');
check($comment1 instanceof NotifiableInterface, 'Commentaire implémente NotifiableInterface.');
check($ticket->getNotificationMessage() !== '', 'Ticket fournit un message de notification.');
check($comment1->getNotificationMessage() !== '', 'Commentaire fournit un message de notification.');
echo PHP_EOL . $checks . " tests TP2 réussis." . PHP_EOL;
