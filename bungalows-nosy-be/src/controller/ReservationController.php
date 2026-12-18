<?php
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
        $idBungalow = (int) $_POST['id_bungalow'];
        $arrivee = $_POST['arrivee'];
        $depart = $_POST['depart'];
        $adultes = (int) $_POST['adultes'];
        $enfants = (int) ($_POST['enfants'] ?? 0);

        $erreurs = [];

        // R2
        if(empty($erreurs)) {
            $disponible = Disponibilite::estDisponible(
                $this->db,
                $idBungalow,
                $arrivee,
                $depart
            );

            if(!$disponible) {
                $erreurs[] = "Le bungalow n'est pas disponible pour les dates sélectionnées.";
            }
        }

        Flight::render('accueil', [
            'resultat' => [
                'erreurs' => $erreurs,
                'detail' => empty($erreurs)
                    ? 'Demande acceptable'
                    : null
            ],
            'saisie' => [
                'id_bungalow' => $idBungalow,
                'arrivee' => $arrivee,
                'depart' => $depart,
                'adultes' => $adultes,
                'enfants' => $enfants
            ]
        ]);
    }
}