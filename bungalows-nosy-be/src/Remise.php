<?php
namespace Bungalows;

class Remise
{
    public function remiseDeLongueDuree(
        int $nombreNuits,
        int $total
    ) {
        $pourcentage = 0;

        if($nombreNuits>=14) {
            $pourcentage = 15;
        } elseif ($nombreNuits>=7) {
            $pourcentage = 10;
        }

        $remise = (int) round($total * $pourcentage / 100);
        $net = $total - $remise;

        return [
            'type' => 'Remise de longue Durée',
            'pourcentage' => $pourcentage,
            'montant' => $remise,
            'net' => $net
        ];
    }


    public function compterSejoursTermines(
        PDO $db,
        string $email,
        string $jour
    ): int {
        $sql = "
            SELECT COUNT(*)
            FROM reservation
            WHERE LOWER(TRIM(email)) = LOWER(TRIM(:email))
              AND statut = 'CONFIRMEE'
              AND depart <= :jour
        ";

        $requete = $db->prepare($sql);
        $requete->execute([
            ':email' => trim($email),
            ':jour' => $jour
        ]);

        return (int) $requete->fetchColumn();
    }

    public function contientHauteSaison(
        string $arrivee,
        string $depart
    ): bool {
        foreach (Dates::nuits($arrivee, $depart) as $nuit) {
            $moisJour = substr($nuit, 5); // MM-JJ

            $ete = $moisJour >= '07-15' && $moisJour <= '09-15';
            $finAnnee = $moisJour >= '12-15' || $moisJour <= '01-05';

            if ($ete || $finAnnee) {
                return true;
            }
        }

        return false;
    }

    public function remiseDeFidelite(
        int $nombreSejours,
        bool $hauteSaison,
        int $sousTotal
    ): array {
        $pourcentage = 0;

        if (!$hauteSaison) {
            if ($nombreSejours >= 5) {
                $pourcentage = 8;
            } elseif ($nombreSejours >= 2) {
                $pourcentage = 5;
            }
        }

        $type = $hauteSaison
            ? 'Aucune remise fidélité (haute saison)'
            : 'Remise de fidélité';

        return $this->creerRemise($type, $pourcentage, $sousTotal);
    }

    public function choisirRemise(
        array $longueDuree,
        array $fidelite
    ): array {
        if ($longueDuree['pourcentage'] === 0
            && $fidelite['pourcentage'] === 0) {
            return $this->creerRemise('Aucune remise', 0, $longueDuree['sousTotal']);
        }

        if ($longueDuree['pourcentage'] >= $fidelite['pourcentage']) {
            return $longueDuree;
        }

        return $fidelite;
    }

    private function creerRemise(
        string $type,
        int $pourcentage,
        int $sousTotal
    ): array {
        $montant = (int) round(
            $sousTotal * $pourcentage / 100,
            0,
            PHP_ROUND_HALF_UP
        );

        return [
            'type' => $type,
            'pourcentage' => $pourcentage,
            'montant' => $montant,
            'sousTotal' => $sousTotal,
            'net' => $sousTotal - $montant
        ];
    }
}