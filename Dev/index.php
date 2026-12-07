<?php

/**
 * Page d'accueil avec bouton de connexion et formulaire de recherche d'un trajet.
 * 
 * On arrive à cette page en cliquant sur un lien ou depuis resultats.php si on
 * veut changer les critères de recherche. Dans ce dernier cas, on préremplit
 * le formulaire.
 */

require_once 'config.php';
// Titre de la page, utilisé dans php/entete.php
$titre = 'UNIDRIVE - Accueil';
// L'utilisateur connecté, ou null
$u = utilisateur_connecte();
// Liste de lieux dans la base de données
$pdo = getPDO();
$lieux = $pdo->query('SELECT libelle FROM lieux ORDER BY libelle')->fetchAll(PDO::FETCH_COLUMN);

$d = [
    'depart_id' => champ($_GET, 'depart_id'), // $_GET['depart_id'] s'il est défini ou '' sinon
    'depart_libelle' => champ($_GET, 'depart_libelle'),
    'arrivee_id' => champ($_GET, 'arrivee_id'),
    'arrivee_libelle' => champ($_GET, 'arrivee_libelle'),
    'date' => champ($_GET, 'date') ?: date('Y-m-d'),
    'heure' => champ($_GET, 'heure') ?: '07:00',
];

// Retrouver une valeur dans $_GET ou une valeur par défaut sinon
function get($cle, $defaut = "")
{
    if (isset($_GET[$cle])) {
        return e($_GET[$cle]);
    }
    return e($defaut);
}

require 'php/entete.php';
?>

<div style="text-align: center; margin-left: 10%; margin-right: 10%; margin-top: 10px; margin-bottom: 10px;">
    <p class="noir">Bienvenue sur UNIDRIVE !</p>
    <p><b>Ne fais pas la route seul jusqu’à l’IUT</b><br>
        UNIDRIVE connecte les étudiants
        de l’IUT d’Arles pour partager les trajets du quotidien.
        Propose un covoiturage ou cherche-en un !</p>
</div>

<form method="get" action="resultats.php">
    <div class="contour-carte">
        <div class="carte-trouve-ton-trajet">
            <h1 style="text-align: center;">Trouve ton trajet</h1>
            <hr>

            <div class="choix-depart-arrivee">
                <div class="choix-lieu">
                    <fieldset>
                        <legend>Départ</legend>   
                        <label><input type="radio" name="depart_id" value="1" <?= checked($d["depart_id"] == "1") ?>> IUT</label>
                        <label><input type="radio" name="depart_id" value="2" <?= checked($d["depart_id"] == "2") ?>> Gare</label>
                        <label><input type="radio" name="depart_id" value="3" <?= checked($d["depart_id"] == "3") ?>> Centre-ville</label>
                        <label><input type="radio" name="depart_id" value="4" <?= checked($d["depart_id"] == "4") ?>> Resto U</label>
                        <label for="depart_libelle">Rechercher une ville</label>
                        <input type="search" id="depart_libelle" name="depart_libelle" list="lieux" value="<?= e($d['depart_libelle']) ?>" placeholder="Ex. Marseille">
                    </fieldset>
                </div>
                <div class="choix-lieu">
                    <fieldset>
                        <legend>Arrivée</legend>
                        <label><input type="radio" name="arrivee_id" value="1" <?= checked($d["arrivee_id"] == "1") ?>> IUT</label>
                        <label><input type="radio" name="arrivee_id" value="2" <?= checked($d["arrivee_id"] == "2") ?>> Gare</label>
                        <label><input type="radio" name="arrivee_id" value="3" <?= checked($d["arrivee_id"] == "3") ?>> Centre-ville</label>
                        <label><input type="radio" name="arrivee_id" value="4" <?= checked($d["arrivee_id"] == "4") ?>> Resto U</label>
                        <label for="arrivee_libelle">Rechercher une ville</label>
                        <input type="search" id="arrivee_libelle" name="arrivee_libelle" list="lieux" value="<?= e($d['arrivee_libelle']) ?>" placeholder="Ex. Arles">
                    </fieldset>
                </div>
            </div>
            <hr>
            <div class="choix-date-heure">
                <div class="choix-date">
                    <p>
                        Date : <input type="date" name="date" value="<?= e($d['date']) ?>" required>
                    </p>
                </div>
                <div class="choix-heure">
                    <p>
                        Départ à partir de : <input type="time" name="heure" value="<?= e($d['heure']) ?>" required>
                    </p>
                </div>
            </div>
        </div>
        <p style="text-align: center; padding-bottom: 5px;">
            <input class="bouton-en-route" type="submit" value="En route !">
        </p>
    </div>
</form>

<div class="carte-derniers-trajets">
    <h2>Derniers trajets</h2>
    <?php
    // Les 10 dernières annonces publiées, sans les trajets complets ou déjà passés
    $sql = "SELECT a.id, a.date, a.heure, a.places, a.regulier, a.jours_semaine, a.date_fin,
               a.aller_retour, a.heure_retour,
               l1.libelle AS depart_libelle, l2.libelle AS arrivee_libelle,
               u.prenom, u.formation, u.annee
        FROM annonces a
        INNER JOIN lieux l1 ON l1.id = a.depart
        INNER JOIN lieux l2 ON l2.id = a.arrivee
        INNER JOIN utilisateurs u ON u.id = a.id_conducteur
        WHERE a.places > 0
          AND ((a.regulier = 0 AND TIMESTAMP(a.date, a.heure) >= :maintenant)
               OR (a.regulier = 1 AND a.date_fin >= :aujourdhui))
        ORDER BY a.id DESC
        LIMIT 10";
    $st = $pdo->prepare($sql);
    $st->execute([':maintenant' => date('Y-m-d H:i:s'), ':aujourdhui' => date('Y-m-d')]);
    $resultats = $st->fetchAll();
    if (!$resultats): ?>
        <p>Aucun trajet à venir pour le moment.</p>
    <?php endif;
    foreach ($resultats as $r): ?>
        <div>
            <a href="annonce.php?id=<?= $r['id'] ?>">
                <p>
                    Départ à <?= e(substr($r['heure'], 0, 5)) ?> : <?= e($r['depart_libelle']) ?> → <?= e($r['arrivee_libelle']) ?>
                </p>
                <p>
                    Places restantes : <?= $r['places'] ?>
                </p>
                <p>
                    Trajet régulier : <?= $r['regulier'] ? 'oui' : 'non' ?>
                </p>
                <?php if ($r['regulier']): ?>
                    <p>
                        Jours : <?= e(str_replace(',', ', ', $r['jours_semaine'])) ?> (jusqu'au <?= e($r['date_fin']) ?>)
                    </p>
                <?php else: ?>
                    <p>
                        Date : <?= e($r['date']) ?>
                    </p>
                <?php endif; ?>
                <p>
                    Aller-retour : <?= $r['aller_retour'] ? 'oui' : 'non' ?>
                </p>
                <?php if ($r['aller_retour']): ?>
                    <p>
                        Retour : <?= $r['regulier'] ? 'les jours indiqués' : e($r['date']) ?> à <?= e(substr($r['heure_retour'], 0, 5)) ?>
                    </p>
                <?php endif; ?>
                <p>
                    Conducteur : <?= e($r['prenom']) ?> (<?= e($r['formation']) ?>, année <?= $r['annee'] ?>)
                </p>
            </a>
        </div>

<hr>
<?php endforeach; ?>
</div>

<datalist id="lieux">
    <?php foreach ($lieux as $lieu): ?>
        <option value="<?= e($lieu) ?>">
        <?php endforeach; ?>
</datalist>
<script>
    const lieuxDisponibles = Array.from(document.querySelectorAll('#lieux option'), option => option.value);
    const groupesLieu = [
        { radios: document.querySelectorAll('input[name="depart_id"]'), recherche: document.getElementById('depart_libelle') },
        { radios: document.querySelectorAll('input[name="arrivee_id"]'), recherche: document.getElementById('arrivee_libelle') }
    ];

    groupesLieu.forEach(groupe => {
        const actualiserRecherche = () => {
            const radioSelectionne = Array.from(groupe.radios).some(radio => radio.checked);
            groupe.recherche.required = !radioSelectionne;
            groupe.recherche.setCustomValidity('');
        };

        groupe.radios.forEach(radio => {
            radio.addEventListener('change', () => {
                groupe.recherche.value = '';
                actualiserRecherche();
            });
        });

        groupe.recherche.addEventListener('input', () => {
            if (groupe.recherche.value !== '') {
                groupe.radios.forEach(radio => radio.checked = false);
            }
            actualiserRecherche();
        });

        actualiserRecherche();
    });

    document.querySelector('form[action="resultats.php"]').addEventListener('submit', event => {
        let lieuxValides = true;

        groupesLieu.forEach(groupe => {
            const radioSelectionne = Array.from(groupe.radios).some(radio => radio.checked);
            const valeurValide = radioSelectionne || lieuxDisponibles.includes(groupe.recherche.value.trim());
            groupe.recherche.setCustomValidity(valeurValide ? '' : 'Choisissez une ville dans la liste.');
            lieuxValides = lieuxValides && valeurValide;
        });

        if (!lieuxValides) {
            event.preventDefault();
            event.currentTarget.reportValidity();
        }
    });
</script>
<?php require 'php/pied.php'; ?>