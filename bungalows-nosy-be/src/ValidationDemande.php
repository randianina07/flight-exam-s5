<?php

use Bungalows\Dates;

class ValidationDemande{

public function validerDates($arrivee, $depart, $jourSimule)
{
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
        return ['erreurs' => ['La date d’arrivée ne peut pas être dans le passé']];
    }

    $ecartJour = Dates::ecartJours($arrivee, $depart);

    if ($ecartJour <= 0) {
        return ['erreurs' => ['La date de départ doit être après la date d’arrivée']];
    }

    return ['erreurs' => []];
}

public function validerCapacite() {
    
}


}