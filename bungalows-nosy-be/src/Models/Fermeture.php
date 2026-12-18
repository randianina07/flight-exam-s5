<?php
namespace Bungalows\Models;
use PDO;
class Fermeture
{
    private ?int $id = null;
    private int $id_bungalow;
    private string $debut;
    private string $fin;
    private ?string $motif;

    public function __construct(
        int $id_bungalow = 0,
        string $debut = '',
        string $fin = '',
        ?string $motif = null
    ) {
        $this->id_bungalow = $id_bungalow;
        $this->debut = $debut;
        $this->fin = $fin;
        $this->motif = $motif;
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

    public function getDebut(): string
    {
        return $this->debut;
    }

    public function setDebut(string $debut): void
    {
        $this->debut = $debut;
    }

    public function getFin(): string
    {
        return $this->fin;
    }

    public function setFin(string $fin): void
    {
        $this->fin = $fin;
    }

    public function getMotif(): ?string
    {
        return $this->motif;
    }

    public function setMotif(?string $motif): void
    {
        $this->motif = $motif;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'id_bungalow' => $this->id_bungalow,
            'debut' => $this->debut,
            'fin' => $this->fin,
            'motif' => $this->motif
        ];
    }

    public static function lister(PDO $db, int $bungalowId): array
    {
        $stmt = $db->prepare("
            SELECT *
            FROM fermeture
            WHERE id_bungalow = :id_bungalow
            ORDER BY debut
        ");

        $stmt->execute([
            'id_bungalow' => $bungalowId
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function trouver(PDO $db, int $id): ?array
    {
        $stmt = $db->prepare("
            SELECT *
            FROM fermeture
            WHERE id = :id
        ");

        $stmt->execute(['id' => $id]);

        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public static function creer(PDO $db, array $data): int
    {
        $stmt = $db->prepare("
            INSERT INTO fermeture (
                id_bungalow,
                debut,
                fin,
                motif
            )
            VALUES (
                :id_bungalow,
                :debut,
                :fin,
                :motif
            )
        ");

        $stmt->execute([
            'id_bungalow' => $data['id_bungalow'],
            'debut' => $data['debut'],
            'fin' => $data['fin'],
            'motif' => $data['motif'] ?? null
        ]);

        return (int) $db->lastInsertId();
    }

    public static function modifier(PDO $db, int $id, array $data): bool
    {
        $stmt = $db->prepare("
            UPDATE fermeture
            SET id_bungalow = :id_bungalow,
                debut = :debut,
                fin = :fin,
                motif = :motif
            WHERE id = :id
        ");

        $stmt->execute([
            'id_bungalow' => $data['id_bungalow'],
            'debut' => $data['debut'],
            'fin' => $data['fin'],
            'motif' => $data['motif'] ?? null,
            'id' => $id
        ]);

        return $stmt->rowCount() > 0;
    }

    public static function supprimer(PDO $db, int $id): bool
    {
        $stmt = $db->prepare("
            DELETE FROM fermeture
            WHERE id = :id
        ");

        $stmt->execute(['id' => $id]);

        return $stmt->rowCount() > 0;
    }
}