<?php

require_once __DIR__ . '/Utilisateur.php';

class Technicien extends Utilisateur
{
    private string $specialite;

    public function __construct(int $id, string $nom, string $prenom, string $email, string $specialite)
    {
        parent::__construct($id, $nom, $prenom, $email);
        if (trim($specialite) === '') {
            throw new InvalidArgumentException('Spécialité invalide.');
        }
        $this->specialite = $specialite;
    }

    public function getSpecialite(): string { return $this->specialite; }
    public function getRole(): string { return 'Technicien'; }
}
