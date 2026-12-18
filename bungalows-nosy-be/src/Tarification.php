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
}