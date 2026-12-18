<?php
declare(strict_types=1);

namespace Bungalows;

class ValidationDemande
{
    public function validerDates(
        string $arrivee,
        string $depart,
        string $jourSimule
    ): array {
        $dateArrivee = Dates::lire($arrivee);
        $dateDepart = Dates::lire($depart);
        $dateJour = Dates::lire($jourSimule);

        if (
            $dateArrivee === null ||
            $dateDepart === null ||
            $dateJour === null
        ) {
            return ['erreurs' => ['Dates invalides']];
        }

        if ($dateArrivee < $dateJour) {
            return [
                'erreurs' => ['La date d’arrivée ne peut pas être dans le passé']
            ];
        }

        $ecartJour = Dates::ecartJours($arrivee, $depart);

        if ($ecartJour <= 0) {
            return [
                'erreurs' => ['La date de départ doit être après la date d’arrivée']
            ];
        }

        return ['erreurs' => []];
    }

    public function validerCapacite(
        int $adultes,
        int $enfants,
        int $capacite
    ): array {
        if ($adultes < 0 || $enfants < 0 || $capacite <= 0) {
            return ['erreurs' => ['Nombre de personnes ou capacité invalide']];
        }

        $placesNecessaires = $adultes + (int) ceil($enfants / 2);

        if ($placesNecessaires > $capacite) {
            return [
                'erreurs' => [
                    'La capacité du bungalow est insuffisante. Places nécessaires : '
                    . $placesNecessaires
                ]
            ];
        }

        return ['erreurs' => []];
    }

    public function validerAdultes(int $adultes): array
    {
        if ($adultes < 1) {
            return ['erreurs' => ['Il faut au moins un adulte']];
        }

        return ['erreurs' => []];
    }

    public function validerDuree(
        string $arrivee,
        string $depart
    ): array {
        if (
            Dates::lire($arrivee) === null ||
            Dates::lire($depart) === null
        ) {
            return ['erreurs' => ['Dates invalides']];
        }

        $nombreNuits = Dates::ecartJours($arrivee, $depart);

        if ($nombreNuits <= 0) {
            return [
                'erreurs' => ['La date de départ doit être après l’arrivée']
            ];
        }

        if ($nombreNuits > 30) {
            return [
                'erreurs' => ['Le séjour ne peut pas dépasser 30 nuits']
            ];
        }

        return ['erreurs' => []];
    }

    public function validerDemande(
        string $arrivee,
        string $depart,
        string $jourSimule,
        int $adultes,
        int $enfants,
        int $capacite
    ): array {
        $erreurs = [];

        $resultatDates = $this->validerDates(
            $arrivee,
            $depart,
            $jourSimule
        );

        if (!empty($resultatDates['erreurs'])) {
            return $resultatDates['erreurs'];
        }

        $resultatAdultes = $this->validerAdultes($adultes);
        $erreurs = array_merge($erreurs, $resultatAdultes['erreurs']);

        $resultatDuree = $this->validerDuree($arrivee, $depart);
        $erreurs = array_merge($erreurs, $resultatDuree['erreurs']);

        $resultatCapacite = $this->validerCapacite(
            $adultes,
            $enfants,
            $capacite
        );

        $erreurs = array_merge($erreurs, $resultatCapacite['erreurs']);

        return $erreurs;
    }
}
