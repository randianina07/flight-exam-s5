<?php
namespace Bungalows;

class Tarification{
    public function obtenirCoefficientSaison($nuit) :float{
        $date = Dates::lire($nuit);
        if($date === null){
               throw new \InvalidArgumentException("Date de nuit invalide : " . $nuit);  
        }
        $mois = (int) $date->format('m');  
        $jour = (int) $date->format('d');
         if (($mois === 7 && $jour >= 15) || $mois === 8 || ($mois === 9 && $jour <= 15) ) {
            return 1.50;
        }
         if (($mois === 12 && $jour >= 15) || ($mois === 1 && $jour <= 5) ) {
            return 1.50;
        }
        if (($mois >= 5 && $mois < 7) || ($mois === 7 && $jour <= 14)) { 
            return 1.20;
        }
            if ( ($mois === 9 && $jour >= 16) ||  $mois === 10 || $mois === 11  ) {   
            return 1.20;
        }
        return 1;
    }

   public function obtenirCoefficientWeekEnd(string $nuit): float
{
    $date = Dates::lire($nuit);

    if ($date === null) {
        throw new \InvalidArgumentException("Date de nuit invalide : " . $nuit);
    }

    $jourSemaine = (int) $date->format('N');

    if ($jourSemaine === 5 || $jourSemaine === 6) {
        return 1.20;
    }

    return 1.00;
    }

    public function calculerPrixNuit(string $nuit,int $base) : int {
        $coefficientSaison = $this->obtenirCoefficientSaison($nuit);
        $coefficientWeekEnd = $this->obtenirCoefficientWeekEnd($nuit);

        $numerateur = $base * $coefficientSaison * $coefficientWeekEnd;

        // 5000 car il y a deux coefficients 
        $prix = intdiv($numerateur + 5000,10000);

        return $prix;
    }

    public function calculerPrixNuits(string $arrivee,string $depart, int $tarif): array{
        $nuits = Dates::nuits($arrivee,$depart);
        $details = [] ;

        foreach ($nuits as $nuit) {
            $prix = $this->calculerPrixNuit($nuit,$tarif);

            $details [] = [
                'date' => $nuit,
                'prix' => $prix
            ];

        }
        return $details;
    }
    public function calculerSousTotal(array $details): int
{
    $sousTotal = 0;

    foreach ($details as $nuit) {
        $sousTotal += $nuit['prix'];
    }

    return $sousTotal;
}
public function estHauteSaison(string $nuit): bool
{
    return $this->obtenirCoefficientSaison($nuit) === 1.50;
}
public function verifierSejourMinimal(string $arrivee, string $depart): bool
{
    $nuits = Dates::nuits($arrivee, $depart);

    $minimum = 1;
    $contientHauteSaison = false;
    $contientPeriodeNoel = false;

    foreach ($nuits as $nuit) {
        $date = Dates::lire($nuit);

        $mois = (int) $date->format('m');
        $jour = (int) $date->format('d');

        if (
            ($mois === 12 && $jour >= 24) ||
            ($mois === 1 && $jour === 1)
        ) {
            $contientPeriodeNoel = true;
        }

        if ($this->estHauteSaison($nuit)) {
            $contientHauteSaison = true;
        }
    }

    if ($contientPeriodeNoel) {
        $minimum = 5;
    } elseif ($contientHauteSaison) {
        $minimum = 3;
    }

    $nombreNuits = count($nuits);

    return $nombreNuits >= $minimum;
}

    public function calculerTaxeSejour(
        int $adultes,
        int $nombreNuits
    ): int {
        return $adultes * min($nombreNuits, 7) * 2000;
    }

    public function calculerAcompte(
        int $net,
        string $arrivee,
        string $jour
    ): int {
        $joursAvantArrivee = Dates::ecartJours($jour, $arrivee);

        if ($joursAvantArrivee < 7) {
            return $net;
        }

        $acompte = (int) (ceil(($net * 0.30) / 1000) * 1000);

        return min($acompte, $net);
    }
}