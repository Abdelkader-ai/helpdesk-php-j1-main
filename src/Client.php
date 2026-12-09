<?php

require_once __DIR__ . '/Utilisateur.php';

class Client extends Utilisateur
{
    public function getRole(): string
    {
        return 'Client';
    }
}
