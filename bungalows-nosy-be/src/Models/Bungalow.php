<?php

namespace Bungalows\Models;
use PDO;
class Bungalow
{
    private ?int $id = null;
    private string $nom;
    private int $capacite;
    private int $prix_base;

    public function __construct(
        string $nom = '',
        int $capacite = 0,
        int $prix_base = 0
    ) {
        $this->nom = $nom;
        $this->capacite = $capacite;
        $this->prix_base = $prix_base;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): void
    {
        $this->id = $id;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function setNom(string $nom): void
    {
        $this->nom = $nom;
    }

    public function getCapacite(): int
    {
        return $this->capacite;
    }

    public function setCapacite(int $capacite): void
    {
        $this->capacite = $capacite;
    }

    public function getPrixBase(): int
    {
        return $this->prix_base;
    }

    public function setPrixBase(int $prix_base): void
    {
        $this->prix_base = $prix_base;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'nom' => $this->nom,
            'capacite' => $this->capacite,
            'prix_base' => $this->prix_base
        ];
    }

    public static function lister(PDO $db): array
    {
        $stmt = $db->query("
            SELECT *
            FROM bungalow
            ORDER BY id
        ");

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function trouver(PDO $db, int $id): ?array
    {
        $stmt = $db->prepare("
            SELECT *
            FROM bungalow
            WHERE id = :id
        ");

        $stmt->execute(['id' => $id]);

        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public static function creer(PDO $db, array $data): int
    {
        $stmt = $db->prepare("
            INSERT INTO bungalow (
                nom,
                capacite,
                prix_base
            )
            VALUES (
                :nom,
                :capacite,
                :prix_base
            )
        ");

        $stmt->execute([
            'nom' => $data['nom'],
            'capacite' => $data['capacite'],
            'prix_base' => $data['prix_base']
        ]);

        return (int) $db->lastInsertId();
    }

    public static function modifier(PDO $db, int $id, array $data): bool
    {
        $stmt = $db->prepare("
            UPDATE bungalow
            SET nom = :nom,
                capacite = :capacite,
                prix_base = :prix_base
            WHERE id = :id
        ");

        $stmt->execute([
            'nom' => $data['nom'],
            'capacite' => $data['capacite'],
            'prix_base' => $data['prix_base'],
            'id' => $id
        ]);

        return $stmt->rowCount() > 0;
    }

    public static function supprimer(PDO $db, int $id): bool
    {
        $stmt = $db->prepare("
            DELETE FROM bungalow
            WHERE id = :id
        ");

        $stmt->execute(['id' => $id]);

        return $stmt->rowCount() > 0;
    }
}