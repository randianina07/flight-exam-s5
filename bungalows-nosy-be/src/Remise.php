<?php
namespace Bungalows;

use PDO;

class Remise
{
    public function remiseDeLongueDuree(
        int $nombreNuits,
        int $sousTotal
    ): array {

        $pourcentage = 0;

        if ($nombreNuits >= 14) {
            $pourcentage = 15;
        } elseif ($nombreNuits >= 7) {
            $pourcentage = 10;
        }

        return $this->creerRemise(
            'Longue durée',
            $pourcentage,
            $sousTotal
        );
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

        $req = $db->prepare($sql);

        $req->execute([
            ':email' => trim($email),
            ':jour' => $jour
        ]);

        return (int) $req->fetchColumn();
    }

    public function contientHauteSaison(
        string $arrivee,
        string $depart
    ): bool {

        $tarification = new Tarification();

        foreach (Dates::nuits($arrivee, $depart) as $nuit) {

            if ($tarification->estHauteSaison($nuit)) {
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

        return $this->creerRemise(
            'Fidélité',
            $pourcentage,
            $sousTotal
        );
    }

    public function choisirRemise(
        array $longueDuree,
        array $fidelite
    ): array {

        if (
            $longueDuree['pourcentage']
            >= $fidelite['pourcentage']
        ) {

            if ($longueDuree['pourcentage'] === 0) {
                return $this->creerRemise(
                    'Aucune remise',
                    0,
                    $longueDuree['sousTotal']
                );
            }

            return $longueDuree;
        }

        return $fidelite;
    }

    private function creerRemise(
        string $type,
        int $pourcentage,
        int $sousTotal
    ): array {

        $montant = intdiv(
            $sousTotal * $pourcentage + 50,
            100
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