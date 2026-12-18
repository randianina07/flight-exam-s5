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
}