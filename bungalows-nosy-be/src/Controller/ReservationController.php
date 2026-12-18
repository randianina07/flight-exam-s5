<?php
declare(strict_types=1);

namespace Bungalows\Controller;

use Bungalows\Models\Reservation;
use Bungalows\Models\Bungalow;
use Bungalows\Models\Fermeture;
use Bungalows\Disponibilite;
use Bungalows\ValidationDemande;
use Bungalows\Remise;
use Bungalows\Tarification;
use Bungalows\Annulation;
use Bungalows\Dates;
use Flight;
use PDO;

class ReservationController
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function listerReservations(): array
    {
        return Reservation::lister($this->db);
    }

    public function listerBungalows(): array
    {
        return Bungalow::lister($this->db);
    }

    public function listerFermetures(int $bungalowId): array
    {
        return Fermeture::lister($this->db, $bungalowId);
    }

    public function devis(): void
    {
        $d = Flight::request()->data;

        $idBungalow = (int) $d->id_bungalow;
        $nomClient = trim((string) $d->nom_client);
        $email = trim((string) $d->email);
        $arrivee = (string) $d->arrivee;
        $depart = (string) $d->depart;
        $adultes = (int) $d->adultes;
        $enfants = (int) $d->enfants;
        $jour = (string) ($d->jour ?: date('Y-m-d'));

        $erreurs = [];

        $requete = $this->db->prepare(
            'SELECT capacite, prix_base FROM bungalow WHERE id = ?'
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
                $jour,
                $adultes,
                $enfants,
                (int) $bungalow['capacite']
            );
        }

        if (empty($erreurs)) {
            $disponible = Disponibilite::estDisponible(
                $this->db,
                $idBungalow,
                $arrivee,
                $depart
            );

            if (!$disponible) {
                $erreurs[] =
                    "Le bungalow n'est pas disponible pour les dates sélectionnées.";
            }
        }

        $resultat = [
            'erreurs' => $erreurs,
            'message' => null,
            'detail' => [],
            'nombreNuits' => 0,
            'sousTotal' => 0,
            'remise' => null,
            'taxe' => 0,
            'total' => 0,
            'acompte' => 0,
            'reservable' => false
        ];

        if (empty($erreurs)) {
            $tarification = new Tarification();

            if (!$tarification->verifierSejourMinimal($arrivee, $depart)) {
                $resultat['erreurs'][] =
                    "Séjour trop court : minimum de 5 nuits à Noël, "
                    . "3 nuits en haute saison et 1 nuit sinon.";
            } else {
                $nombreNuits = Dates::ecartJours($arrivee, $depart);

                $detail = $tarification->calculerPrixNuits(
                    $arrivee,
                    $depart,
                    (int) $bungalow['prix_base']
                );

                $sousTotal = $tarification->calculerSousTotal($detail);

                $remiseService = new Remise();

                $nombreSejours = $remiseService->compterSejoursTermines(
                    $this->db,
                    $email,
                    $jour
                );

                $hauteSaison = $remiseService->contientHauteSaison(
                    $arrivee,
                    $depart
                );

                $remiseLongueDuree = $remiseService->remiseDeLongueDuree(
                    $nombreNuits,
                    $sousTotal
                );

                $remiseFidelite = $remiseService->remiseDeFidelite(
                    $nombreSejours,
                    $hauteSaison,
                    $sousTotal
                );

                $remise = $remiseService->choisirRemise(
                    $remiseLongueDuree,
                    $remiseFidelite
                );

                $net = $remise['net'];

                $taxe = $tarification->calculerTaxeSejour(
                    $adultes,
                    $nombreNuits
                );

                $total = $net + $taxe;

                $acompte = $tarification->calculerAcompte(
                    $net,
                    $arrivee,
                    $jour
                );

                $resultat = [
                    'erreurs' => [],
                    'message' => 'Devis calculé avec succès.',
                    'detail' => array_map(
                        fn($nuit) => [$nuit['date'], $nuit['prix']],
                        $detail
                    ),
                    'nombreNuits' => $nombreNuits,
                    'sousTotal' => $sousTotal,
                    'remise' => $remise,
                    'taxe' => $taxe,
                    'total' => $total,
                    'acompte' => $acompte,
                    'nombreSejoursTermines' => $nombreSejours,
                    'reservable' => true
                ];
            }
        }

        page([
            'resultat' => $resultat,
            'resultatAnnulation' => null,
            'message' => !empty($resultat['erreurs'])
                ? [
                    'type' => 'erreur',
                    'texte' => implode(' ', $resultat['erreurs'])
                ]
                : (
                    !empty($resultat['message'])
                    ? [
                        'type' => 'ok',
                        'texte' => $resultat['message']
                    ]
                    : null
                ),
            'saisie' => [
                'id_bungalow' => $idBungalow,
                'nom_client' => $nomClient,
                'email' => $email,
                'arrivee' => $arrivee,
                'depart' => $depart,
                'adultes' => $adultes,
                'enfants' => $enfants
            ],
            'jour' => $jour
        ]);
    }

    public function reserver(): void
    {
        $d = Flight::request()->data;

        $idBungalow = (int) $d->id_bungalow;
        $nomClient = trim((string) $d->nom_client);
        $email = trim((string) $d->email);
        $arrivee = (string) $d->arrivee;
        $depart = (string) $d->depart;
        $adultes = (int) $d->adultes;
        $enfants = (int) $d->enfants;
        $jour = (string) ($d->jour ?: date('Y-m-d'));

        $transactionOuverte = false;

        try {
            $this->db->exec('BEGIN IMMEDIATE');
            $transactionOuverte = true;

            $requete = $this->db->prepare(
                'SELECT capacite, prix_base FROM bungalow WHERE id = ?'
            );

            $requete->execute([$idBungalow]);
            $bungalow = $requete->fetch(PDO::FETCH_ASSOC);

            $erreurs = [];

            if (!$bungalow) {
                $erreurs[] = "Le bungalow sélectionné n'existe pas.";
            } else {
                $validation = new ValidationDemande();

                $erreurs = $validation->validerDemande(
                    $arrivee,
                    $depart,
                    $jour,
                    $adultes,
                    $enfants,
                    (int) $bungalow['capacite']
                );
            }

            if (empty($erreurs)) {
                $disponible = Disponibilite::estDisponible(
                    $this->db,
                    $idBungalow,
                    $arrivee,
                    $depart
                );

                if (!$disponible) {
                    $erreurs[] =
                        "Le bungalow n'est pas disponible pour les dates sélectionnées.";
                }

                $tarification = new Tarification();

                if (!$tarification->verifierSejourMinimal($arrivee, $depart)) {
                    $erreurs[] =
                        "Séjour trop court : minimum de 5 nuits à Noël, "
                        . "3 nuits en haute saison et 1 nuit sinon.";
                }
            }

            if (!empty($erreurs)) {
                $this->db->exec('ROLLBACK');
                $transactionOuverte = false;

                page([
                    'message' => [
                        'type' => 'erreur',
                        'texte' => implode(' ', $erreurs)
                    ],
                    'saisie' => [
                        'id_bungalow' => $idBungalow,
                        'nom_client' => $nomClient,
                        'email' => $email,
                        'arrivee' => $arrivee,
                        'depart' => $depart,
                        'adultes' => $adultes,
                        'enfants' => $enfants
                    ],
                    'jour' => $jour
                ]);

                return;
            }

            $nombreNuits = Dates::ecartJours($arrivee, $depart);

            $detail = $tarification->calculerPrixNuits(
                $arrivee,
                $depart,
                (int) $bungalow['prix_base']
            );

            $sousTotal = $tarification->calculerSousTotal($detail);

            $remiseService = new Remise();

            $nombreSejours = $remiseService->compterSejoursTermines(
                $this->db,
                $email,
                $jour
            );

            $hauteSaison = $remiseService->contientHauteSaison(
                $arrivee,
                $depart
            );

            $remiseLongueDuree = $remiseService->remiseDeLongueDuree(
                $nombreNuits,
                $sousTotal
            );

            $remiseFidelite = $remiseService->remiseDeFidelite(
                $nombreSejours,
                $hauteSaison,
                $sousTotal
            );

            $remise = $remiseService->choisirRemise(
                $remiseLongueDuree,
                $remiseFidelite
            );

            $net = $remise['net'];

            $taxe = $tarification->calculerTaxeSejour(
                $adultes,
                $nombreNuits
            );

            $acompte = $tarification->calculerAcompte(
                $net,
                $arrivee,
                $jour
            );

            $idReservation = Reservation::creer($this->db, [
                'id_bungalow' => $idBungalow,
                'nom_client' => $nomClient,
                'email' => $email,
                'arrivee' => $arrivee,
                'depart' => $depart,
                'adultes' => $adultes,
                'enfants' => $enfants,
                'statut' => 'CONFIRMEE',
                'net' => $net,
                'taxe' => $taxe,
                'verse' => $acompte
            ]);

            $this->db->exec('COMMIT');
            $transactionOuverte = false;

            page([
                'message' => [
                    'type' => 'ok',
                    'texte' => "Réservation n°{$idReservation} confirmée ! "
                        . "Acompte enregistré : "
                        . number_format($acompte, 0, ',', ' ')
                        . " Ar."
                ],
                'saisie' => [],
                'jour' => $jour
            ]);

        } catch (\Throwable $e) {
            if ($transactionOuverte) {
                try {
                    $this->db->exec('ROLLBACK');
                } catch (\Throwable $rollbackErreur) {
                    // Ignorer les erreurs de rollback
                }
            }

            page([
                'message' => [
                    'type' => 'erreur',
                    'texte' => "Impossible d'effectuer la réservation : "
                        . $e->getMessage()
                ],
                'saisie' => [
                    'id_bungalow' => $idBungalow,
                    'nom_client' => $nomClient,
                    'email' => $email,
                    'arrivee' => $arrivee,
                    'depart' => $depart,
                    'adultes' => $adultes,
                    'enfants' => $enfants
                ],
                'jour' => $jour
            ]);
        }
    }


public function annuler(int $id): void
{
    $d = Flight::request()->data;

    $dateAnnulation = trim(
        (string) (
            $d->date_annulation
            ?? $d->jour
            ?? date('Y-m-d')
        )
    );

    try {
        $serviceAnnulation = new Annulation(
            new Tarification(),
            $this->db
        );

        $resultatAnnulation = $serviceAnnulation->annulerReservation(
            $id,
            $dateAnnulation
        );

        page([
            'resultat' => null,
            'resultatAnnulation' => $resultatAnnulation,
            'message' => [
                'type' => $resultatAnnulation['succes'] ? 'ok' : 'erreur',
                'texte' => $resultatAnnulation['message']
            ],
            'saisie' => [],
            'jour' => $dateAnnulation,
            'reservations' => $this->chargerReservations(),
            'bungalows' => Bungalow::lister($this->db)
        ]);

    } catch (\Throwable $e) {
        page([
            'resultat' => null,
            'resultatAnnulation' => [
                'succes' => false,
                'message' => "Erreur pendant l'annulation : " . $e->getMessage()
            ],
            'message' => [
                'type' => 'erreur',
                'texte' => "Erreur pendant l'annulation : " . $e->getMessage()
            ],
            'saisie' => [],
            'jour' => $dateAnnulation,
            'reservations' => $this->chargerReservations(),
            'bungalows' => Bungalow::lister($this->db)
        ]);
    }
}

private function chargerReservations(): array
{
    $requete = $this->db->query(
        'SELECT r.*, b.nom AS bungalow
         FROM reservation r
         JOIN bungalow b ON b.id = r.id_bungalow
         ORDER BY r.arrivee, r.id'
    );

    return $requete->fetchAll(PDO::FETCH_ASSOC);
}

}