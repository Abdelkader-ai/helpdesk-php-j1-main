<?php

require_once __DIR__ . '/Contract/NotifiableInterface.php';

class Commentaire implements NotifiableInterface
{
    private string $contenu;
    private Utilisateur $auteur;

    public function __construct(string $contenu, Utilisateur $auteur)
    {
        if (trim($contenu) === '') {
            throw new InvalidArgumentException('Le commentaire ne peut pas être vide.');
        }
        $this->contenu = $contenu;
        $this->auteur = $auteur;
    }

    public function getContenu(): string { return $this->contenu; }
    public function getAuteur(): Utilisateur { return $this->auteur; }

    public function getNotificationMessage(): string
    {
        return 'Un nouveau commentaire a été ajouté par ' . $this->auteur->getDisplayName() . '.';
    }
}
