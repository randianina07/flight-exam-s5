<?php
declare(strict_types=1);

namespace Bungalows\Controller;

use Bungalows\Reservation;
use Bungalows\Bungalow;
use Bungalows\Fermeture;
use Bungalows\Disponibilite;
use Bungalows\ValidationDemande;
use Bungalows\Remise;
use Flight;
use PDO;
use Bungalows\Dates;
class ReservationController {
    private PDO $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    public function listerReservations(): array {
        return Reservation::lister($this->db);
    }

    public function listerBungalows(): array {
        return Bungalow::lister($this->db);
    }

    public function listerFermetures(int $bungalowId): array {
        return Fermeture::lister($this->db, $bungalowId);
    }

    public function devis(): void
    {
        $d = Flight::request()->data;

        $idBungalow = (int) $d->id_bungalow;
        $arrivee = (string) $d->arrivee;
        $depart = (string) $d->depart;
        $adultes = (int) $d->adultes;
        $enfants = (int) $d->enfants;
        $jourSimule = (string) ($d->jour ?: date('Y-m-d'));

        $erreurs = [];

        $requete = $this->db->prepare(
            'SELECT capacite FROM bungalow WHERE id = ?'
        );

        $requete->execute([$idBungalow]);

        $bungalow = $requete->fetch(PDO::FETCH_ASSOC);

        if (!$bungalow) {
            $erreurs[] = 'Le bungalow sélectionné n’existe pas.';
        } else {
            $validation = new ValidationDemande();

            $erreurs = $validation->validerDemande(
                $arrivee,
                $depart,
                $jourSimule,
                $adultes,
                $enfants,
                (int) $bungalow['capacite']
            );
        }

        // R2 : vérifier la disponibilité uniquement si les autres validations passent.
        if (empty($erreurs)) {
            $disponible = Disponibilite::estDisponible(
                $this->db,
                $idBungalow,
                $arrivee,
                $depart
            );

            if (!$disponible) {
                $erreurs[] = "Le bungalow n'est pas disponible pour les dates sélectionnées.";
            }
        }

        $nombreNuits = 0;
        $sousTotal = 0;
        $remise = null;

        // R8
        if (empty($erreurs)) {
            $nombreNuits = Dates::ecartJours($arrivee, $depart);

            $remiseFonction = new Remise();
            $remise = $remiseFonction->remiseDeLongueDuree(
                $nombreNuits,
                $sousTotal
            );
        }

        page([
            'resultat' => [
                'erreurs' => $erreurs,
                'message' => empty($erreurs) ? 'Demande acceptable' : null,
                'detail' => [],
                'nombreNuits' =>  $nombreNuits,
                'sousTotal' => $sousTotal,
                'remise' => $remise
            ],
            'saisie' => [
                'id_bungalow' => $idBungalow,
                'arrivee' => $arrivee,
                'depart' => $depart,
                'adultes' => $adultes,
                'enfants' => $enfants,
                'jour' => $jourSimule
            ],
            'jour' => $jourSimule
        ]);
    }
}