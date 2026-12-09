<?php

require_once __DIR__ . '/src/ticket.php';
require_once __DIR__ . '/src/Client.php';
require_once __DIR__ . '/src/Technicien.php';
require_once __DIR__ . '/src/Commentaire.php';

// Démonstration du TP1 conservée : création et modification des tickets.
echo "Bienvenue dans le projet Helpdesk !" . PHP_EOL;
$ticket1 = new Ticket(1, "Ordinateur ne démarre plus", "L'ordinateur ne s'allume plus.", "haute", "ouvert");
$ticket2 = new Ticket(2, "Problème de connexion Wi-Fi", "La connexion Wi-Fi ne fonctionne pas.", "normale", "ouvert");
$ticket3 = new Ticket(3, "Accès à la messagerie impossible", "Impossible de se connecter à la messagerie.", "critique", "ouvert");

echo PHP_EOL . "===== ETAT INITIAL (TP1) =====" . PHP_EOL;
$ticket1->display();
$ticket2->display();
$ticket3->display();
$ticket1->changePriority("critique");
$ticket2->changeTitle("Connexion Wi-Fi rétablie");
$ticket3->close();
echo PHP_EOL . "===== ETAT FINAL (TP1) =====" . PHP_EOL;
$ticket1->display();
$ticket2->display();
$ticket3->display();

// Démonstration des notions obligatoires du TP2.
echo PHP_EOL . "===== TP2 : RELATIONS, HERITAGE ET POLYMORPHISME =====" . PHP_EOL;
$client = new Client(10, 'Martin', 'Alice', 'alice@example.com');
$technicien = new Technicien(20, 'Dupont', 'Karim', 'karim@example.com', 'Réseau');
$ticket = new Ticket(12, 'Connexion impossible', 'Le poste ne se connecte plus au réseau.', 'haute', 'ouvert', $client);
$ticket->assignTo($technicien);
$ticket->addComment(new Commentaire('Je rencontre le problème depuis ce matin.', $client));
$ticket->addComment(new Commentaire('Je vais vérifier la configuration réseau.', $technicien));
$ticket->display();
echo $client->getDisplayName() . ' - ' . $client->getRole() . PHP_EOL;
echo $technicien->getDisplayName() . ' - ' . $technicien->getRole() . ' - Spécialité : ' . $technicien->getSpecialite() . PHP_EOL;

function displayNotification(NotifiableInterface $item): void
{
    echo $item->getNotificationMessage() . PHP_EOL;
}

echo PHP_EOL . "===== NOTIFICATIONS (POLYMORPHISME) =====" . PHP_EOL;
displayNotification($ticket);
foreach ($ticket->getComments() as $commentaire) {
    displayNotification($commentaire);
}
