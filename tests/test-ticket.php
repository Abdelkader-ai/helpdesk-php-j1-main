<?php

require_once __DIR__ . '/../src/ticket.php';

$ticket1 = new Ticket(
    1,
    "Ordinateur ne démarre plus",
    "L'ordinateur ne s'allume plus.",
    "haute",
    "ouvert"
);

$ticket2 = new Ticket(
    2,
    "Impossible d'accéder à la messagerie",
    "La connexion à la messagerie est impossible.",
    "normale",
    "ouvert"
);

echo "===== DEUX TICKETS =====" . PHP_EOL;

echo $ticket1->getTitle() . PHP_EOL;
echo $ticket2->getTitle() . PHP_EOL;

$ticket3 = new Ticket(
    3,
    "Problème imprimante",
    "L'imprimante ne fonctionne plus.",
    "normale",
    "ouvert"
);

echo PHP_EOL . "===== AVANT MODIFICATION =====" . PHP_EOL;
$ticket3->display();

$ticket3->changeTitle("Imprimante hors service");
$ticket3->changePriority("haute");
$ticket3->close();

echo PHP_EOL . "===== APRES MODIFICATION =====" . PHP_EOL;
$ticket3->display();

echo PHP_EOL . "===== TESTS DES ERREURS =====" . PHP_EOL;

try {
    $ticket3->changePriority("urgente++");
} catch (InvalidArgumentException $e) {
    echo "Priorité invalide refusée." . PHP_EOL;
}

try {
    $ticket3->changeTitle("   ");
} catch (InvalidArgumentException $e) {
    echo "Titre vide refusé." . PHP_EOL;
}

try {
    echo $ticket3->priority;
} catch (Error $e) {
    echo "Accès direct à la propriété refusé." . PHP_EOL;
}