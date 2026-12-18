<?php
namespace Bungalows\Models;
use PDO;
class Reservation
{
    private ?int $id = null;
    private int $id_bungalow;
    private string $nom_client;
    private string $email;
    private string $arrivee;
    private string $depart;
    private int $adultes;
    private int $enfants;
    private string $statut;
    private int $net;
    private int $taxe;
    private int $verse;
    private ?int $penalite;
    private ?int $remboursement;
    private string $cree_le;
    private ?string $annulee_le;

    public function __construct(
        int $id_bungalow = 0,
        string $nom_client = '',
        string $email = '',
        string $arrivee = '',
        string $depart = '',
        int $adultes = 1,
        int $enfants = 0,
        string $statut = 'CONFIRMEE',
        int $net = 0,
        int $taxe = 0,
        int $verse = 0,
        ?int $penalite = null,
        ?int $remboursement = null,
        ?string $cree_le = null,
        ?string $annulee_le = null
    ) {
        $this->id_bungalow = $id_bungalow;
        $this->nom_client = $nom_client;
        $this->email = $email;
        $this->arrivee = $arrivee;
        $this->depart = $depart;
        $this->adultes = $adultes;
        $this->enfants = $enfants;
        $this->statut = $statut;
        $this->net = $net;
        $this->taxe = $taxe;
        $this->verse = $verse;
        $this->penalite = $penalite;
        $this->remboursement = $remboursement;
        $this->cree_le = $cree_le ?? date('Y-m-d H:i:s');
        $this->annulee_le = $annulee_le;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): void
    {
        $this->id = $id;
    }

    public function getIdBungalow(): int
    {
        return $this->id_bungalow;
    }

    public function setIdBungalow(int $id): void
    {
        $this->id_bungalow = $id;
    }

    public function getNomClient(): string
    {
        return $this->nom_client;
    }

    public function setNomClient(string $nom): void
    {
        $this->nom_client = $nom;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email): void
    {
        $this->email = $email;
    }

    public function getArrivee(): string
    {
        return $this->arrivee;
    }

    public function setArrivee(string $arrivee): void
    {
        $this->arrivee = $arrivee;
    }

    public function getDepart(): string
    {
        return $this->depart;
    }

    public function setDepart(string $depart): void
    {
        $this->depart = $depart;
    }

    public function getAdultes(): int
    {
        return $this->adultes;
    }

    public function setAdultes(int $adultes): void
    {
        $this->adultes = $adultes;
    }

    public function getEnfants(): int
    {
        return $this->enfants;
    }

    public function setEnfants(int $enfants): void
    {
        $this->enfants = $enfants;
    }

    public function getStatut(): string
    {
        return $this->statut;
    }

    public function setStatut(string $statut): void
    {
        $this->statut = $statut;
    }

    public function getNet(): int
    {
        return $this->net;
    }

    public function setNet(int $net): void
    {
        $this->net = $net;
    }

    public function getTaxe(): int
    {
        return $this->taxe;
    }

    public function setTaxe(int $taxe): void
    {
        $this->taxe = $taxe;
    }

    public function getVerse(): int
    {
        return $this->verse;
    }

    public function setVerse(int $verse): void
    {
        $this->verse = $verse;
    }

    public function getPenalite(): ?int
    {
        return $this->penalite;
    }

    public function setPenalite(?int $penalite): void
    {
        $this->penalite = $penalite;
    }

    public function getRemboursement(): ?int
    {
        return $this->remboursement;
    }

    public function setRemboursement(?int $remboursement): void
    {
        $this->remboursement = $remboursement;
    }

    public function getCreeLe(): string
    {
        return $this->cree_le;
    }

    public function setCreeLe(string $date): void
    {
        $this->cree_le = $date;
    }

    public function getAnnuleeLe(): ?string
    {
        return $this->annulee_le;
    }

    public function setAnnuleeLe(?string $date): void
    {
        $this->annulee_le = $date;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'id_bungalow' => $this->id_bungalow,
            'nom_client' => $this->nom_client,
            'email' => $this->email,
            'arrivee' => $this->arrivee,
            'depart' => $this->depart,
            'adultes' => $this->adultes,
            'enfants' => $this->enfants,
            'statut' => $this->statut,
            'net' => $this->net,
            'taxe' => $this->taxe,
            'verse' => $this->verse,
            'penalite' => $this->penalite,
            'remboursement' => $this->remboursement,
            'cree_le' => $this->cree_le,
            'annulee_le' => $this->annulee_le
        ];
    }

    public static function lister(PDO $db): array
    {
        $stmt = $db->query("
            SELECT
                r.*,
                b.nom AS bungalow_nom
            FROM reservation r
            INNER JOIN bungalow b ON b.id = r.id_bungalow
            ORDER BY r.cree_le DESC
        ");

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function trouver(PDO $db, int $id): ?array
    {
        $stmt = $db->prepare("
            SELECT
                r.*,
                b.nom AS bungalow_nom
            FROM reservation r
            INNER JOIN bungalow b ON b.id = r.id_bungalow
            WHERE r.id = :id
        ");

        $stmt->execute(['id' => $id]);

        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public static function creer(PDO $db, array $data): int
    {
        $stmt = $db->prepare("
            INSERT INTO reservation (
                id_bungalow,
                nom_client,
                email,
                arrivee,
                depart,
                adultes,
                enfants,
                statut,
                net,
                taxe,
                verse,
                penalite,
                remboursement,
                cree_le,
                annulee_le
            )
            VALUES (
                :id_bungalow,
                :nom_client,
                :email,
                :arrivee,
                :depart,
                :adultes,
                :enfants,
                :statut,
                :net,
                :taxe,
                :verse,
                :penalite,
                :remboursement,
                :cree_le,
                :annulee_le
            )
        ");

        $stmt->execute([
            'id_bungalow' => $data['id_bungalow'],
            'nom_client' => $data['nom_client'],
            'email' => $data['email'],
            'arrivee' => $data['arrivee'],
            'depart' => $data['depart'],
            'adultes' => $data['adultes'],
            'enfants' => $data['enfants'] ?? 0,
            'statut' => $data['statut'] ?? 'CONFIRMEE',
            'net' => $data['net'],
            'taxe' => $data['taxe'],
            'verse' => $data['verse'],
            'penalite' => $data['penalite'] ?? null,
            'remboursement' => $data['remboursement'] ?? null,
            'cree_le' => $data['cree_le'] ?? date('Y-m-d H:i:s'),
            'annulee_le' => $data['annulee_le'] ?? null
        ]);

        return (int) $db->lastInsertId();
    }

    public static function modifier(PDO $db, int $id, array $data): bool
    {
        $stmt = $db->prepare("
            UPDATE reservation
            SET id_bungalow = :id_bungalow,
                nom_client = :nom_client,
                email = :email,
                arrivee = :arrivee,
                depart = :depart,
                adultes = :adultes,
                enfants = :enfants,
                statut = :statut,
                net = :net,
                taxe = :taxe,
                verse = :verse,
                penalite = :penalite,
                remboursement = :remboursement,
                annulee_le = :annulee_le
            WHERE id = :id
        ");

        $stmt->execute([
            'id_bungalow' => $data['id_bungalow'],
            'nom_client' => $data['nom_client'],
            'email' => $data['email'],
            'arrivee' => $data['arrivee'],
            'depart' => $data['depart'],
            'adultes' => $data['adultes'],
            'enfants' => $data['enfants'],
            'statut' => $data['statut'],
            'net' => $data['net'],
            'taxe' => $data['taxe'],
            'verse' => $data['verse'],
            'penalite' => $data['penalite'] ?? null,
            'remboursement' => $data['remboursement'] ?? null,
            'annulee_le' => $data['annulee_le'] ?? null,
            'id' => $id
        ]);

        return $stmt->rowCount() > 0;
    }
}