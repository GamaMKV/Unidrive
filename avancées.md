# Unidrive : suivi d'avancement Mathis (front)
## Séance du 1er décembre 2026
### Ce qui à été fait en gros
Poser les normes CSS de base du site à partir de la charte graphique et de la maquette Figma, puis commencer le header.

- `style.css` : variables de couleurs, polices et arrondi ; styles de base (`body`, `h1`–`h6`, `a`) ; boutons `.btn-ud`, `.btn-ud-creme` et `.btn-ud-jaune`...
- **Header** (`php/entete.php`), commun à toutes les pages :
  - navbar Bootstrap (`navbar-expand-lg`) avec logo SVG (à remodifier), burger et menu repliable (`collapse`) ;
  - liens affichés selon la connexion (PHP) ; bouton « Publier un trajet » qui renvoie vers la connexion si on n'est pas connecté ;
  - sur mobile, le menu s'ouvre par-dessus la page, en jaune, avec les coins arrondis en bas ;
  - sur PC, le burger disparaît et le contenu passe en ligne dans le header.

---

## Séance du 2/3 décembre 2026
Mathis : Avancée sur le header mobile avec le logo "coupé", refonte des boutons sans Boostrap car bug sur bug, base du footer, création de classes pour la suite
Jennifer et Morgane : Inclusion des icones en SVG et du reste des polices
Gabriel : V1 de la page de connexion quasiment finie, manque seulement l'option de connexion rapide par l'ENT (décorative uniquement). Structure de la carte de recherche quasiment finie, reste plus qu'a modifier et styliser le form en lui-même. Puis styliser la carte avec le fond et les icones.

## Séance du 4/7 décembre 2026
Morgane & Jennifer : Mise à jour du doc sql avec toutes les communes nécessaires, création du bouton "connexion rapide" via ENT + class bouton retour, css carte trouve ton trajet, photo de profil
Gabriel : carte profil
Mathis : php suite
Page résulat et annonces urgent !!!
