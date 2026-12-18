<?php

namespace Bungalows;

use PDO;
use PDOException;

class Annulation
{
    private Tarification $tarificationService;
    private PDO $db;

    public function __construct(Tarification $tarificationService, PDO $db)
    {
        $this->tarificationService = $tarificationService;
        $this->db = $db;
    }

    public function calculerJoursAvantArrivee(
        string $arrivee,
        string $annulation
    ): int {
        return Dates::ecartJours($annulation, $arrivee);
    }

    public function calculerPourcentagePenalite(
        int $joursAvantArrivee,
        string $dateArrivee
    ): int {
        $estHauteSaison = $this->tarificationService->estHauteSaison($dateArrivee);

        if ($estHauteSaison) {
            if ($joursAvantArrivee >= 28) {
                return 0;
            } elseif ($joursAvantArrivee >= 14) {
                return 30;
            } elseif ($joursAvantArrivee >= 4) {
                return 70;
            } else {
                return 100;
            }
        }

        if ($joursAvantArrivee >= 14) {
            return 0;
        } elseif ($joursAvantArrivee >= 7) {
            return 30;
        } elseif ($joursAvantArrivee >= 2) {
            return 70;
        } else {
            return 100;
        }
    }

    public function calculerPenalite(int $net, int $pourcentage): int
    {
        return intdiv($net * $pourcentage + 50, 100);
    }

    public function calculerRemboursement(int $verse, int $penalite): int
    {
        return max(0, $verse - $penalite);
    }

    public function calculerResteDu(int $penalite, int $verse): int
    {
        return max(0, $penalite - $verse);
    }

    public function annulerReservation(
        int $idReservation,
        string $dateAnnulation
    ): array {

        if (Dates::lire($dateAnnulation) === null) {
            return [
                'succes' => false,
                'message' => 'Date d’annulation invalide.'
            ];
        }

        try {
            $this->db->beginTransaction();

            // Récupération avec le modèle Reservation
            $reservation = Reservation::trouver(
                $this->db,
                $idReservation
            );

            if (!$reservation) {
                $this->db->rollBack();

                return [
                    'succes' => false,
                    'message' => 'Réservation introuvable.'
                ];
            }

            if ($reservation['statut'] !== 'CONFIRMEE') {
                $this->db->rollBack();

                return [
                    'succes' => false,
                    'message' => 'Cette réservation ne peut pas être annulée.'
                ];
            }

            if ($dateAnnulation >= $reservation['depart']) {
                $this->db->rollBack();

                return [
                    'succes' => false,
                    'message' => 'Impossible d’annuler : le séjour est terminé.'
                ];
            }

            // Calcul des jours avant l'arrivée
            $jours = $this->calculerJoursAvantArrivee(
                $reservation['arrivee'],
                $dateAnnulation
            );

            // Calcul du pourcentage de pénalité
            $pourcentage = $this->calculerPourcentagePenalite(
                $jours,
                $reservation['arrivee']
            );

            // Calcul de la pénalité
            $penalite = $this->calculerPenalite(
                (int) $reservation['net'],
                $pourcentage
            );

            // Calcul du remboursement
            $remboursement = $this->calculerRemboursement(
                (int) $reservation['verse'],
                $penalite
            );

            // Calcul du reste à payer
            $resteDu = $this->calculerResteDu(
                $penalite,
                (int) $reservation['verse']
            );

            // Modification avec le modèle Reservation
            $donnees = [
                'id_bungalow' => (int) $reservation['id_bungalow'],
                'nom_client' => $reservation['nom_client'],
                'email' => $reservation['email'],
                'arrivee' => $reservation['arrivee'],
                'depart' => $reservation['depart'],
                'adultes' => (int) $reservation['adultes'],
                'enfants' => (int) $reservation['enfants'],
                'statut' => 'ANNULEE',
                'net' => (int) $reservation['net'],
                'taxe' => (int) $reservation['taxe'],
                'verse' => (int) $reservation['verse'],
                'penalite' => $penalite,
                'remboursement' => $remboursement,
                'annulee_le' => $dateAnnulation
            ];

            $modification = Reservation::modifier(
                $this->db,
                $idReservation,
                $donnees
            );

            if (!$modification) {
                $this->db->rollBack();

                return [
                    'succes' => false,
                    'message' => 'La réservation n’a pas pu être annulée.'
                ];
            }

            $this->db->commit();

            return [
                'succes' => true,
                'message' => 'Réservation annulée avec succès.',
                'jours_avant_arrivee' => $jours,
                'pourcentage_penalite' => $pourcentage,
                'penalite' => $penalite,
                'remboursement' => $remboursement,
                'reste_du' => $resteDu
            ];

        } catch (PDOException $e) {

            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            throw $e;
        }
    }
}
