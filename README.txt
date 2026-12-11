UNIDRIVE


1. ADRESSE DU SITE (serveur de l'IUT)

https://a-pedagoarles-mmi.aix.univ-amu.fr/r25012763/sae301/index.php


2. RECHERCHE À SAISIR SUR index.php (affiche plusieurs annonces, le compte user2 seras propriaitaire de la plus part)

Départ  : Gare SNCF (Nîmes)
Arrivée : IUT
Date    : 14/12/2026
Heure   : 07:00


3. COMPOSANTS BOOTSTRAP UTILISÉS (version 5.3.9)

Barre de navigation (navbar) avec menu repliable (collapse)
    index.php, resultats.php, annonce.php, publier.php,
    mes-annonces.php, profil.php, connexion.php
    (en-tête commun : php/entete.php)

Boutons (btn)
    index.php, resultats.php, annonce.php, publier.php,
    mes-annonces.php, profil.php, connexion.php,
    php/annonce_enregistree.php, php/validation_inscription.php

Alertes (alert)
    index.php, connexion.php, profil.php, publier.php

Fenêtres modales (modal) et bouton de fermeture (btn-close)
    index.php, resultats.php, annonce.php (contact du conducteur)
    profil.php (modification du profil)

Cartes (card)
    profil.php

Champs de formulaire (form-control, form-label, form-select)
    profil.php

Interrupteurs (form-check, form-switch)
    publier.php


4. MEILLEURE UTILISATION DE LA GRILLE BOOTSTRAP

index.php
    - La présentation et le formulaire de recherche sont empilés sur mobile,
      puis côte à côte à partir de 992 px, avec un ordre inversé
      (col-12, col-lg-6, order-lg-1, order-lg-2).
    - Les derniers trajets passent de 1 à 2, 3 puis 4 cartes par ligne
      (col-12, col-md-6, col-lg-4, col-xxl-3).
