
### Création

Les dates passées ou impossibles, un retour avant l'aller et un nombre de places hors de 1 à 8 sont refusés, avec un message clair.

Un nouveau lieu n'est plus enregistré si l'annonce échoue, ni créé en double.

On ne peut plus modifier l'annonce de quelqu'un d'autre.

Actualiser la page de confirmation ne republie pas l'annonce : elle est maintenant dans annonce_enregistree.php.

Si le lieu n'existe pas on peut l'ajouter par son adresse et son nom commun.
La commune est ajoutée automatiquement. On distingue ainsi les Lidl de chaque ville, et une recherche « Arles » trouve aussi « Arles - Lidl ». Avec un nom, l'adresse exacte n'est pas affichée, ce qui est mieux pour un domicile.

### Recherche

Le début du nom suffit : « marseille » trouve aussi « Marseille - Metro Noailles ».

Les critères invalides affichent une erreur.

### Carte

Une petite carte openstreetmap avec deux points sur les coordonnées relié par un trait.
