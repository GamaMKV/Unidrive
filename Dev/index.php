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

if ($d['arrivee_id'] === '' && $d['arrivee_libelle'] === '') {
    $d['arrivee_libelle'] = 'IUT';
}

$messageConnexion = $_SESSION['message_connexion'] ?? '';
unset($_SESSION['message_connexion']);

function get($cle, $defaut = "")
{
    if (isset($_GET[$cle])) {
        return e($_GET[$cle]);
    }
    return e($defaut);
}

require 'php/entete.php';
?>

<?php if ($messageConnexion !== ''): ?>
    <div class="alert alert-success container mt-3" role="status"><?= e($messageConnexion) ?></div>
<?php endif; ?>

<div class="container">
    <div class="row mt-4 align-items-center">
        <div class="col-12 col-lg-6 order-lg-2">
            <div
                style="text-align: center; margin-left: 10%; margin-right: 10%; margin-top: 10px; margin-bottom: 10px;">
                <h2 class="noir">Bienvenue sur UNIDRIVE&nbsp;!</h2>
                <p><b>Ne fais pas la route seul jusqu’à l’IUT</b><br>
                    UNIDRIVE connecte les étudiants
                    de l’IUT d’Arles pour partager les trajets du quotidien.
                    Propose un covoiturage ou cherche-en un&nbsp;!</p>
            </div>
        </div>

        <div class="col-12 col-lg-6 order-lg-1">
            <form method="get" action="resultats.php">
                <div class="contour-carte">
                    <div class="carte-trouve-ton-trajet">
                        <h1 style="text-align: center;">Trouve ton trajet</h1>
                        <hr>

                        <div class="choix-depart-arrivee">
                            <div class="choix-lieu">

                                    <legend>Départ :</legend>
                                    <input type="search" id="depart_libelle" name="depart_libelle" list="lieux"
                                        value="<?= e($d['depart_libelle']) ?>" placeholder="Ex. Marseille">

                            </div>
                            <div class="choix-lieu">

                                    <legend>Arrivée :</legend>
                                    <input type="search" id="arrivee_libelle" name="arrivee_libelle" list="lieux"
                                        value="<?= e($d['arrivee_libelle']) ?>" placeholder="Ex. Arles">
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
                                    Heure : <input type="time" name="heure" value="<?= e($d['heure']) ?>" required>
                                </p>
                            </div>
                        </div>
                    </div>
                    <p style="text-align: center; padding-bottom: 5px;">
                        <button class="btn btn-ud btn-ud-jaune bouton-en-route" type="submit">
                            <span class="texte-centre">En route&nbsp;!</span>
                        </button>
                    </p>
                </div>
            </form>
        </div>
    </div>
</div>

<hr>
<div class="carte-derniers-trajets">
    <h2 style="text-align:center;">Derniers trajets</h2>
    <?php
    // Les 10 dernières annonces publiées, sans les trajets complets ou déjà passés
    $sql = "SELECT a.id, a.date, a.heure, a.places, a.regulier, a.jours_semaine, a.date_fin,
               a.afficher_telephone, a.afficher_email, a.afficher_adresse,
               a.pref_animaux, a.pref_musique, a.pref_non_fumeur, a.pref_discussion, a.pref_calme,
               a.aller_retour, a.heure_retour,
               l1.libelle AS depart_libelle, l2.libelle AS arrivee_libelle,
               u.prenom, u.formation, u.annee, u.adresse, u.avatar, u.telephone, u.email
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
    <?php endif; ?>

    <div class="container-fluid">
        <div class="row">
            <?php foreach ($resultats as $r): ?>
                <?php $contactModalId = 'contactModal-' . (int) $r['id']; ?>
                <div class="col-12 col-md-6 col-lg-4 col-xxl-3">
                    <div class="carte-annonce">
                        <a class="lien-carte-annonce" href="annonce.php?id=<?= $r['id'] ?>">
                            <div class="regularite-places">
                                <div class="regularite">
                                    <?= $r['regulier'] ? 'Régulier' : 'Ponctuel' ?>
                                </div>
                                <div class="places">
                                    <?= $r['places'] ?> place<?= $r['places'] > 1 ? 's' : '' ?>
                                    restante<?= $r['places'] > 1 ? 's' : '' ?>
                                </div>
                            </div>
                            <div class="jour-heure">
                                <div class="jour">
                                    <?= e(date_fr($r['date'])) ?>
                                </div>
                                <div class="heure-arrivee">
                                    Arrivée à <?= e(substr($r['heure'], 0, 5)) ?>
                                </div>
                            </div>
                            <div class="trajet">
                                <?= e($r['depart_libelle']) ?> <img src="img/icons/Chevron Down.svg"> <?= e($r['arrivee_libelle']) ?>
                            </div>
                        </a>
                        <div class="carte-profil-annonce">
                            <a class="section-gauche lien-conducteur" href="annonce.php?id=<?= $r['id'] ?>">
                                <div class="zone-conducteur">
                                    <div class="avatar-conducteur">
                                        <img src="img/pdp/<?= e($r['avatar']) ?>">
                                    </div>
                                    <div class="infos-conducteur">
                                        <div class="nom-conducteur">
                                            <?= e($r['prenom']) ?>
                                        </div>
                                        <div class="annee">
                                            <?= e($r['formation']) ?>, année <?= $r['annee'] ?>
                                        </div>
                                            <?php if (!empty($r['afficher_adresse']) && !empty($r['adresse'])): ?>
                                        <div class="adresse">
                                            <?= e($r['adresse']) ?>
                                        </div>
                                    <?php endif; ?>
                                    </div>
                                </div>
                                <div class="preferences">
                                    <ul>
                                        <?php foreach (PREFERENCES as $cle => $libelle): ?>
                                            <?php if (!empty($r[$cle])): ?>
                                                <li class="preference-oui"><img src="img/icons/<?= e($cle) ?>.svg"></li>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            </a>
                            <?php if (!empty($r['afficher_telephone']) && !empty($r['telephone'])
                                || !empty($r['afficher_email']) && !empty($r['email'])): ?>
                                <div class="section-droite">
                                    <?php if (!empty($r['afficher_telephone']) && !empty($r['telephone'])): ?>
                                        <button type="button" class="icone-tel" aria-label="Afficher le téléphone"
                                            data-bs-toggle="modal" data-bs-target="#<?= e($contactModalId) ?>">
                                            <img src="img/icons/telephone.svg" alt="">
                                        </button>
                                    <?php endif; ?>
                                    <?php if (!empty($r['afficher_email']) && !empty($r['email'])): ?>
                                        <button type="button" class="icone-email" aria-label="Afficher l'adresse e-mail"
                                            data-bs-toggle="modal" data-bs-target="#<?= e($contactModalId) ?>">
                                            <img src="img/icons/arobase.png" alt="">
                                        </button>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                            </div>
                    </div>
                    <?php if (!empty($r['afficher_telephone']) && !empty($r['telephone'])
                        || !empty($r['afficher_email']) && !empty($r['email'])): ?>
                        <?php $contact = $r; ?>
                        <?php require 'php/modal_contact.php'; ?>
                    <?php endif; ?>

                </div>
            <?php endforeach; ?>
        </div>
    </div>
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
<?php require 'php/modal_contact.php'; ?>
<?php require 'php/pied.php'; ?>