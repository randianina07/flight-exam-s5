<?php
$e = fn($v) => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$ar = fn($n) => number_format((int) $n, 0, ',', ' ') . ' Ar';
$s = $saisie;
?><!doctype html>
<html lang="fr">

<head>
  <meta charset="utf-8">
  <title>Bungalows de Nosy Be</title>
  <style>
    body {
      font-family: system-ui, sans-serif;
      margin: 0;
      color: #1c2230;
      background: #f6f7fb;
    }

    header {
      background: #222E76;
      color: #fff;
      padding: 14px 24px;
    }

    header span {
      color: #76B729;
    }

    main {
      max-width: 980px;
      margin: 0 auto;
      padding: 20px;
      display: grid;
      gap: 20px;
    }

    section {
      background: #fff;
      border-radius: 8px;
      padding: 18px;
      box-shadow: 0 1px 3px #0002;
    }

    h2 {
      margin: 0 0 12px;
      color: #222E76;
      font-size: 18px;
    }

    form.grille {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 10px;
    }

    label {
      display: grid;
      gap: 4px;
      font-size: 13px;
    }

    input,
    select,
    button {
      padding: 7px;
      font: inherit;
    }

    button {
      background: #222E76;
      color: #fff;
      border: 0;
      border-radius: 4px;
      cursor: pointer;
    }

    button.vert {
      background: #76B729;
    }

    table {
      border-collapse: collapse;
      width: 100%;
      font-size: 14px;
    }

    th,
    td {
      border-bottom: 1px solid #e3e6ee;
      padding: 6px 8px;
      text-align: left;
    }

    td.n,
    th.n {
      text-align: right;
    }

    .ok {
      color: #2d6a00;
    }

    .erreur {
      color: #b00020;
    }

    .annulee {
      color: #888;
      text-decoration: line-through;
    }

    details summary {
      cursor: pointer;
    }
  </style>
</head>

<body>
  <header><strong>Bungalows de Nosy Be</strong> <span>— simulateur de réservation</span></header>
  <main>

    <?php if ($message): ?>
      <section class="<?= $e($message['type']) ?>"><?= $e($message['texte']) ?></section>
    <?php endif; ?>

    <section>
      <h2>Demande de séjour</h2>
      <form method="post" action="/devis" class="grille">
        <label>Bungalow
          <select name="id_bungalow">
            <?php foreach ($bungalows as $b): ?>
              <option value="<?= $e($b['id']) ?>" <?= ((int) ($s['id_bungalow'] ?? 1) === (int) $b['id']) ? 'selected' : '' ?>>
                <?= $e($b['nom']) ?> — <?= $e($b['capacite']) ?> pl. — <?= $ar($b['prix_base']) ?>/nuit
              </option>
            <?php endforeach; ?>
          </select>
        </label>
        <label>Nom du client <input name="nom_client" value="<?= $e($s['nom_client'] ?? '') ?>"></label>
        <label>Email <input name="email" value="<?= $e($s['email'] ?? '') ?>"></label>
        <label>Arrivée <input type="date" name="arrivee" value="<?= $e($s['arrivee'] ?? '') ?>"></label>
        <label>Départ <input type="date" name="depart" value="<?= $e($s['depart'] ?? '') ?>"></label>
        <label>Date du jour (simulation) <input type="date" name="jour" value="<?= $e($jour) ?>"></label>
        <label>Adultes <input type="number" name="adultes" min="0" value="<?= $e($s['adultes'] ?? 2) ?>"></label>
        <label>Enfants (moins de 12 ans) <input type="number" name="enfants" min="0"
            value="<?= $e($s['enfants'] ?? 0) ?>"></label>
        <label>&nbsp;<button type="submit">Calculer le devis</button></label>
      </form>
    </section>

    <?php if ($resultat): ?>
      <section>
        <h2>Résultat</h2>
        <?php if (!empty($resultat['erreurs'])): ?>
          <ul class="erreur">
            <?php foreach ($resultat['erreurs'] as $texte): ?>
              <li><?= $e($texte) ?></li><?php endforeach; ?>
          </ul>
        <?php endif; ?>
        <?php if (!empty($resultat['message'])): ?>
          <p class="ok"><?= $e($resultat['message']) ?></p>
        <?php endif; ?>
        <?php if (!empty($resultat['lignes'])): ?>
          <table>
            <?php foreach ($resultat['lignes'] as [$libelle, $valeur]): ?>
              <tr>
                <td><?= $e($libelle) ?></td>
                <td class="n"><?= is_int($valeur) ? $ar($valeur) : $e($valeur) ?></td>
              </tr>
            <?php endforeach; ?>
          </table>
        <?php endif; ?>

        <?php if (!empty($resultat['remise'])): ?>
          <h3><?= $e($resultat['remise']['type']) ?></h3>

          <table>
            <tr>
              <td>Nombre de nuits</td>
              <td class="n"><?= $e($resultat['nombreNuits']) ?></td>
            </tr>
            <tr>
              <td>Sous-total</td>
              <td class="n"><?= $ar($resultat['sousTotal']) ?></td>
            </tr>
            <tr>
              <td>Pourcentage de remise</td>
              <td class="n"><?= $e($resultat['remise']['pourcentage']) ?> %</td>
            </tr>
            <tr>
              <td>Montant de la remise</td>
              <td class="n"><?= $ar($resultat['remise']['montant']) ?></td>
            </tr>
            <tr>
              <td>Net après remise</td>
              <td class="n"><?= $ar($resultat['remise']['net']) ?></td>
            </tr>
            <tr>
              <td>Séjours terminés du client</td>
              <td class="n"><?= $e($resultat['nombreSejoursTermines'] ?? 0) ?></td>
            </tr>
            <tr>
              <td>Taxe de séjour</td>
              <td class="n"><?= $ar($resultat['taxe']) ?></td>
            </tr>
            <tr>
              <td><strong>Total à payer</strong></td>
              <td class="n"><strong><?= $ar($resultat['total']) ?></strong></td>
            </tr>
            <tr>
              <td><strong>Acompte à verser</strong></td>
              <td class="n"><strong><?= $ar($resultat['acompte']) ?></strong></td>
            </tr>
          </table>
        <?php endif; ?>

        <?php if (!empty($resultat['detail'])): ?>
          <details>
            <summary>Détail nuit par nuit</summary>
            <table>
              <?php foreach ($resultat['detail'] as [$nuit, $prix]): ?>
                <tr>
                  <td><?= $e($nuit) ?></td>
                  <td class="n"><?= $ar($prix) ?></td>
                </tr>
              <?php endforeach; ?>
            </table>
          </details>
        <?php endif; ?>
        <?php if (!empty($resultat['reservable'])): ?>
          <form method="post" action="/reserver" style="margin-top:12px">
            <?php foreach (['id_bungalow', 'nom_client', 'email', 'arrivee', 'depart', 'adultes', 'enfants'] as $c): ?>
              <input type="hidden" name="<?= $c ?>" value="<?= $e($s[$c] ?? '') ?>">
            <?php endforeach; ?>
            <input type="hidden" name="jour" value="<?= $e($jour) ?>">
            <button class="vert" type="submit">Réserver et verser l'acompte</button>
          </form>
        <?php endif; ?>
      </section>
    <?php endif; ?>

    <section>
      <h2>Réservations</h2>
      <table>
        <tr>
          <th>N°</th>
          <th>Bungalow</th>
          <th>Client</th>
          <th>Séjour</th>
          <th class="n">Net</th>
          <th class="n">Versé</th>
          <th>Statut</th>
          <th></th>
        </tr>
        <?php foreach ($reservations as $r): ?>
          <tr class="<?= $r['statut'] === 'ANNULEE' ? 'annulee' : '' ?>">
            <td><?= $e($r['id']) ?></td>
            <td><?= $e($r['bungalow']) ?></td>
            <td><?= $e($r['nom_client']) ?></td>
            <td><?= $e($r['arrivee']) ?> → <?= $e($r['depart']) ?></td>
            <td class="n"><?= $ar($r['net']) ?></td>
            <td class="n"><?= $ar($r['verse']) ?></td>
            <td>
              <?= $e($r['statut']) ?>  <?= $r['statut'] === 'ANNULEE' ? ' (pénalité ' . $ar($r['penalite']) . ', remb. ' . $ar($r['remboursement']) . ')' : '' ?>
            </td>
            <td><?php if ($r['statut'] === 'CONFIRMEE'): ?>
                <form method="post" action="/annuler/<?= $e($r['id']) ?>">
                  <input type="hidden" name="jour" value="<?= $e($jour) ?>">
                  <button type="submit">Annuler</button>
                </form>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </table>
      <p><small>Date du jour utilisée pour l'annulation : <?= $e($jour) ?> (modifiable dans le formulaire).</small></p>
    </section>
  </main>
  <?php if (isset($resultatAnnulation)): ?>
    <section>
      <h2>Résultat de l'annulation</h2>

      <?php if ($resultatAnnulation['succes']): ?>
        <p class="ok">
          <?= $e($resultatAnnulation['message']) ?>
        </p>

        <table>
          <tr>
            <td>Jours avant l'arrivée</td>
            <td class="n"><?= $e($resultatAnnulation['jours_avant_arrivee']) ?></td>
          </tr>
          <tr>
            <td>Pourcentage de pénalité</td>
            <td class="n"><?= $e($resultatAnnulation['pourcentage_penalite']) ?> %</td>
          </tr>
          <tr>
            <td>Pénalité</td>
            <td class="n"><?= $ar($resultatAnnulation['penalite']) ?></td>
          </tr>
          <tr>
            <td>Remboursement</td>
            <td class="n"><?= $ar($resultatAnnulation['remboursement']) ?></td>
          </tr>
          <tr>
            <td>Reste à payer</td>
            <td class="n"><?= $ar($resultatAnnulation['reste_du']) ?></td>
          </tr>
        </table>
      <?php else: ?>
        <p class="erreur">
          <?= $e($resultatAnnulation['message']) ?>
        </p>
      <?php endif; ?>
    </section>
  <?php endif; ?>
</body>

</html>