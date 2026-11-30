# Projet SAÉ 301 Covoiturage

Squelette du site web pour la SAÉ 301/303.

## Contenu

Ce dossier contient les fichiers nécessaires pour faire marcher une version préliminaire de l'application web. Le fichier `sql/schema.sql` contient la base de données. Cette base de données a deux comptes enregistrés : `user1/user123` et `user2/user200`.

## Installation

Instructions pour un déploiement local de développement sur votre ordinateur ou pour un déploiement de production sur le serveur web pédagogique.

### Développement

Vous avez besoin de XAMPP pour un déploiement. Étapes :

1. Créez une base de données appelée `sae301` avec phpMyAdmin et importez le fichier `sql/schema.sql`.
2. Copiez ce répertoire dans votre dossier `htdocs`.
3. Modifiez vos coordonnées dans le fichier `config.php`, lignes 3 à 5.
4. Le site web est accessible localement à l'adresse URL `http://localhost/sae301/index.php`.

Vous trouverez plus d'explications [ici](https://aldo-gonzalez-lorenzo.pedaweb.univ-amu.fr/2025/r213-tp1.html).

### Production

Étapes :

1. Allez sur [phpMyAdmin](https://a-pedagoarles-mmi.aix.univ-amu.fr/phpmyadmin/), connectez-vous et importez le fichier `sql/schema.sql` sur votre base de données.
2. Copiez ce répertoire dans votre dossier avec FileZilla.
3. Modifiez vos coordonnées dans le fichier `config.php`, lignes 3 à 9.

Vous trouverez plus d'explications [ici](https://aldo-gonzalez-lorenzo.pedaweb.univ-amu.fr/2025/r213-tp2.html).

## Utilisation de l'IA

Ce code a été initialement généré avec le prompt suivant :

```markdown
Fais un site web pour un portail de covoiturage à destinations des étudiants d'un diplôme. Ce site web est le squelette de base pour un projet de développement en première année, donc il doit utiliser HTML, JavaScript et PHP de base (avec PDO), et pas de CSS a priori.

La base de données contient deux tables : 

1. Table utilisateurs:
	- id
	- prenom: string, obligatoire
	- nom: string, obligatoire
	- email : string. Adresse email, unique
	- mot_de_passe : string, hashé
	- telephone : string, facultatif
	- formation : string, obligatoire
	- annee: int entre 1 et 3, obligatoire
	- avatar : string, "avatar1.png" par défaut
	- bio : text, facultatif
	- vehicule: string
	- pref_animaux: bool, vrai par défaut
	- pref_musique: bool, vrai par défaut
	- pref_non_fumeur: bool, vrai par défaut
	- pref_discussion: bool, vrai par défaut
	- pref_calme: bool, vrai par défaut
	- date_inscription: datetime

2. Table lieux:
	- id, unique
	- libelle: texte
	- latitude: real (coordonnée GPS)
	- longitude: real (coordonnée GPS)

3. Table annonces:
	- id, unique
	- id_conducteur → utilisateurs.id
	- depart : lieux.id
	- arrivee : lieux.id
	- date: date (date de depart)
	- regulier : bool (vrai pour régulier, faux pour ponctuel)
	- date_fin : date, obligatoire si regulier=True
	- jours_semaine : string, obligatoire si regulier=True.
	- heure: time
	- aller_retour: bool (vrai si c'est un aller-retour)
	- heure_retour: time, obligatoire si aller_retour=True
	- places : int (nombre de places restantes, mis à jour par le conducteur)
	- pref_animaux: bool
	- pref_musique: bool
	- pref_non_fumeur: bool
	- pref_discussion: bool
	- pref_calme: bool
	- vehicule: string
	- message : text
	- afficher_telephone : bool
	- afficher_email : bool
	- date_creation : datetime

Il y a les pages suivantes :

- `index.php` est la page d'accueil et de recherche. Il y a un bouton pour se connecter. Il y a un bouton pour proposer un trajet (si on n'est pas connecté, il renvoie vers la connexion). Il y a un formulaire de recherche d'annonce où on peut saisir : 
	- Lieu de départ : on peut cliquer sur l'un de 4 options prédéfinies (IUT, Gare, Centre-ville et Resto U) ou on peut écrire (ça propose les lieux enregistrés dans la base de données)
	- Lieu d'arrivée : pareil
	- Date
	- Horaire de départ. À partir de quelle heure on veut partir
- `connexion.php` est la page de connexion. Il y a un bouton pour s'inscrire (`inscription.php`). Il y a un formulaire pour saisir l'email et le mot de passe. Il est traité par `php/validation_connection.php`.
- `php/validation_connection.php` valide la connexion. Si le compte existe, l'utilisateur est connecté et redirigé vers `index.php`. Sinon, on l'envoie vers `connexion.php` avec un message d'erreur.
- `inscription.php` est la page de connexion. Il a un formulaire pour saisir adresse email, mot de passe, prénom, nom, diplôme et année. Le formulaire est validé par `php/validation_inscription`.
- `php/validation_inscription` valide l'inscription. L'adresse email doit finir par "@etu.univ-amu.fr", le mot de passe contient au moins 6 caractères. Si c'est bon, l'utilisateur est enregistré et on affiche un message de bienvenue avec un liens vers l'accueil. Si ce n'est pas bon, on envoie l'utilisateur vers `inscription.php` avec un message d'erreur.
- `resultats.php` Il y a un rappel des critères de recherche avec un bouton pour les modifier qui envoie vers `index.php`. Il y a la liste d'annonces qui correspondent à la recherche. Les annonces sont des liens vers `annonce.php`. Chaque annonce affiche :
	- L'heure de départ
	- Les lieux de départ et de sortie
	- Le nombre de places
	- S'il est régulier, s'il est un aller-retour.
	- S'il est régulier, les jours de la semaine.
	- Si c'est un aller-retour, la date de retour
	- L'utilisateur, avec sa formation (Info ou MMI) et son année (entre 1 et 3)
- `annonce.php` affiche une annonce. Elle affiche les données de l'annonce, avec l'identité de l'utilisateur (nom, prénom, formation, année, email et téléphone)
- `publier.php` sert à créer une annonce. Un switch permet de choisir si c'est un trajet ponctuel ou régulier. On saisit :
	- Lieu de départ : une des 4 options par défaut avec un bouton radio, un lieux déjà enregistré ou un nouveau lieu (avec libellé et coordonnées GPS)
	- Lieu d'arrivée : pareil
	- Date et heure d'arrivée
	- Si trajet régulier, date de fin et des boutons pour choisir les jours de la semaine.
	- Un bouton radio pour choisir si on veut le retour, et un input pour l'heure de retour
	- Nombre de places
	- Le véhicule (par défaut, comme le profil). C'est facultatif
	- Les préférences avec des boutons radios (prédéfinies par le profil)
	- Un message facultatif
	- Paramètres de contact pour afficher le téléphone et l'adresse email (oui/non)
- `php/validation_publier.php` valide la publication d'une annonce. Si les données sont bien saisies, ajoute le trajet (et peut-être le lieu) dans la base de données et affiche un message de réussite avec un liens vers l'accueil. Sinon, retour à `publier.php` avec un message d'erreur.
- `mes-annonces.php` affiche les annonces d'un utilisateur connecté. Seulement les annonces en cours sont affichées. Chaque annonce affiche :
	- Lieux de départ et arrivée
	- Dates et heures de départ et arrivée
	- Date de fin de l'annonce si c'est un trajet régulier
	- Un formulaire pour augmenter ou réduire le nombre de places avec des boutons "+" et "-"
	- Un bouton pour modifier l'annonce qui dirige vers `publier.php` avec les données pré-renseignées
	- Un bouton pour marquer complet qui met les places restantes à zero
	- Un bouton "Pas cette semaine" pour les trajets régulier qui repousse la date de début à la semaine prochaine.
	- Un bouton pour supprimer l'annonce.
- `profil.php` est la page pour modifier le profil. Un formulaire permet de renseigner ou modifier le prénom, nom, diplôme, année, téléphone, bio, véhicule, préférences (avec des boutons radio), avatar (boutons radio). Il est traité par `php/validation_profil.php`.
- `php/validation_profil.php` valide la modification du profil. Elle met à jour la base de données et renvoie vers `profil.php`.
```