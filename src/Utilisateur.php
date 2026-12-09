<?php

/**
 * Classe de base des utilisateurs du Helpdesk.
 * Elle fait évoluer la classe Utilisateur créée au TP1.
 */
abstract class Utilisateur
{
    public int $id;
    public string $nom;
    public string $prenom;
    public string $email;

    public function __construct(
        int $id,
        string $nom,
        string $prenom,
        string $email
    ) {
        $this->id = $id;
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->email = $email;
    }

    public function display(): void
    {
        echo "ID : " . $this->id . PHP_EOL;
        echo "Nom : " . $this->nom . PHP_EOL;
        echo "Prénom : " . $this->prenom . PHP_EOL;
        echo "Email : " . $this->email . PHP_EOL;
    }

    public function changeEmail(string $newEmail): void
    {
        if (trim($newEmail) === '') {
            throw new InvalidArgumentException("Email invalide.");
        }
        $this->email = $newEmail;
    }

    public function getId(): int { return $this->id; }
    public function getName(): string { return $this->prenom . ' ' . $this->nom; }
    public function getEmail(): string { return $this->email; }
    public function getDisplayName(): string { return $this->getName(); }

    abstract public function getRole(): string;
}
