<?php

require_once __DIR__ . '/Utilisateur.php';
require_once __DIR__ . '/Technicien.php';
require_once __DIR__ . '/Commentaire.php';
require_once __DIR__ . '/Contract/NotifiableInterface.php';

class Ticket implements NotifiableInterface
{
    private int $id;
    private string $title;
    private string $description;
    private string $priority;
    private string $status;
    private ?Utilisateur $createur;
    private ?Technicien $technicienAssigne = null;
    /** @var Commentaire[] */
    private array $commentaires = [];

    public function __construct(
        int $id,
        string $title,
        string $description,
        string $priority,
        string $status,
        ?Utilisateur $createur = null
    ) {
        $this->id = $id;
        $this->description = $description;
        $this->createur = $createur;

        $allowedStatuses = ["ouvert", "en_cours", "ferme"];
        if (!in_array($status, $allowedStatuses, true)) {
            throw new InvalidArgumentException("Etat invalide.");
        }
        $this->status = $status;
        $this->changeTitle($title);
        $this->changePriority($priority);
    }

    public function display(): void
    {
        echo "ID : " . $this->id . PHP_EOL;
        echo "Titre : " . $this->title . PHP_EOL;
        echo "Description : " . $this->description . PHP_EOL;
        echo "Priorité : " . $this->priority . PHP_EOL;
        echo "État : " . $this->status . PHP_EOL;
        if ($this->createur !== null) {
            echo "Créateur : " . $this->createur->getDisplayName() . PHP_EOL;
        }
        if ($this->technicienAssigne !== null) {
            echo "Technicien : " . $this->technicienAssigne->getDisplayName() . PHP_EOL;
        }
        echo "Nombre de commentaires : " . count($this->commentaires) . PHP_EOL;
    }

    public function changeTitle(string $newTitle): void
    {
        if (trim($newTitle) === '') { throw new InvalidArgumentException("Titre invalide."); }
        $this->title = $newTitle;
    }

    public function changePriority(string $priority): void
    {
        $allowedPriorities = ["basse", "normale", "haute", "critique"];
        if (!in_array($priority, $allowedPriorities, true)) { throw new InvalidArgumentException("Priorité invalide."); }
        $this->priority = $priority;
    }

    public function close(): void { $this->status = "ferme"; }
    public function getId(): int { return $this->id; }
    public function getTitle(): string { return $this->title; }
    public function getPriority(): string { return $this->priority; }
    public function getStatus(): string { return $this->status; }

    public function getCreateur(): ?Utilisateur { return $this->createur; }

    public function assignTo(Technicien $technicien): void
    {
        $this->technicienAssigne = $technicien;
    }

    public function getAssignedTechnician(): ?Technicien { return $this->technicienAssigne; }
    public function unassign(): void { $this->technicienAssigne = null; }

    public function addComment(Commentaire $commentaire): void
    {
        $this->commentaires[] = $commentaire;
    }

    /** @return Commentaire[] */
    public function getComments(): array { return $this->commentaires; }

    public function getNotificationMessage(): string
    {
        return 'Le ticket #' . $this->id . ' « ' . $this->title . ' » est actuellement ' . $this->status . '.';
    }
}
