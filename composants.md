#Info

Actuellement le break point est à 992px pour le passage de mobile à ordinateur

class "contour-carte" -> contour jaune
    class "carte-trouve-ton-trajet" -> menu de recherche page d'accueil
        class "choix-depart-arrivee" -> Pour mettre les deux choix de lieux côte à côte
            class="choix-lieu"->départ
            class="choix-lieu"->arrivée
        class="choix-date-heure"
            class="choix-date"
            class="choix-heure"
    class="bouton-en-route"

class="carte-annonce" -> pour afficher dans résultats ou les derniers trajets dans inde
    class="infos-trajet"
        class="regularite-places"
            class="regularite"
            class="places"
        class="heure-arrivee"
        class="trajet"
    class="carte-profil-annonce"
        class="section gauche"
            class="zone-conducteur"
                class="avatar-conducteur"
                class="infos"
                    class="nom-conducteur"
                    class="annee"
                    class="adresse"
            class="preferences"
        class="section-droite"
            class="icone-tel"
            class=icone-email"

class="carte-publier-trajet" -> carte publier un trajet 

class="carte-profil"
    class="banniere"
    class="avatar"
    class="zone-nom-bio"
        class="zone-nom"
        class="biographie"
    class="zone-preferences"

class="modifier-profil"

class="carte-information"
class="carte-preferences"

class="carte-connexion"
    class="valider-connexion" -> pour gérer la position du bouton
        input[type="submit"] -> le visuel du bouton en lui-même

class="bouton-connexion-rapide"

class="carte-inscription"
    class="valider-connexion" -> le même que pour connexion parce que c'est le meme comportement et le meme visuel
        input[type="submit"]
    
class="ligne-fomulaire" au lieu des label

class="zone-h1" -> Zone du haut avec le h1 et le bouton retour
    class="bouton-retour"
