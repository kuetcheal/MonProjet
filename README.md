# MonProjet

### notre fichier variable environnement .env
il contient tous les secrets de notre application ( connection à la bd, les clés publics et secrets des différents API intégrés dans notre application)
et tout ces valeurs sont passés dans notre fichier de configuration config.php à la racine.

### quelques commandes git importantes
git rm -r --cached vendor : retirer un fichier du repos distant


#### l'envoi des emails
alors pour gérer l'envoi des emails ici, nous avons opté pour le service d'envoi des mail MailJet

### commande pour se connecter à la BD MySQL en CMD
mysql -h easytravel-server-public.mysql.database.azure.com -P 3306 -u easyadmin -p --ssl-mode=REQUIRED bd_stock

### Supprimer puis recréer la base Azure
mysql -h easytravel-server-public.mysql.database.azure.com -P 3306 -u easyadmin -p --ssl-mode=REQUIRED -e "DROP DATABASE IF EXISTS bd_stock; CREATE DATABASE bd_stock CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;"

### Importer ton fichier local SQL vers Azure
mysql -h easytravel-server-public.mysql.database.azure.com -P 3306 -u easyadmin -p --ssl-mode=REQUIRED bd_stock < bd_stock.sql



### logique et flux de reservation de billet de bus ou covoiturage
* Le client choisit un bus
→ choisit option flexibilité
→ choisit siège
→ paie directement
→ reçoit billet

* Le client choisit un trajet de covoiturage
→ envoie une demande
→ attend la validation du chauffeur
→ si le chauffeur accepte, la messagerie commence
→ le paiement peut venir après acceptation




### tu veux envoyer le billet par whatsapp sans que le client ait écrit juste avant.
Là, il faut généralement passer par un template message approuvé par WhatsApp/Meta. Les templates servent précisément aux notifications métier comme rappels, mises à jour et confirmations.
Donc la réponse simple est : oui, si tu veux un envoi automatique, il te faut une intégration WhatsApp Business API/Cloud API. Sans ça, tu peux seulement faire une solution manuelle du type bouton “Envoyer sur WhatsApp” qui ouvre l’app, mais pas un vrai envoi serveur automatisé
Pour ton cas concret
Le flux le plus propre serait :
le client réserve sur ton site ;
tu génères déjà le PDF billet ;
tu stockes son numéro au format international ;
tu prévois une case du type :
“J’accepte de recevoir ma confirmation et mon billet sur WhatsApp” ;
côté PHP, après la réservation :
soit tu envoies un template de confirmation avec lien de téléchargement ;
soit tu envoies directement le PDF en document via l’API.
“Si le numéro a un compte WhatsApp”
Ce n’est pas quelque chose que tu peux gérer de façon simple côté front juste avec JS/HTML. En pratique, c’est l’intégration WhatsApp Business qui fera foi lors de l’envoi. Ton application doit surtout :
enregistrer un numéro propre au format international, par exemple +2376... ;
obtenir le consentement ;
tenter l’envoi via l’API ;
gérer l’échec si le message ne peut pas être délivré.

Ce qu’il te faut chez Meta
Il te faudra :
une app Meta ;
un WhatsApp Business Account ;
un numéro professionnel enregistré ;
un token d’accès ;
éventuellement un template approuvé pour les confirmations/réservations.

Mon conseil pratique
Pour démarrer, fais d’abord la version la plus simple :
email comme canal principal ;
WhatsApp en plus, avec un message de confirmation et un lien vers le PDF.
Puis dans un second temps, tu passes à l’envoi direct du PDF sur WhatsApp.
C’est plus facile à déboguer, plus léger, et ça garde une solution de secours si WhatsApp échoue.




### on utilise Flatpickr  comme librairie pour la gestion des calendriers
### on utilise intl-tel-input (LA référence) comme librairie pour gérer l'indice international des numéros
### on utilise 




Les API Google Mpas pour gérer la géolocalisation
- ### Geocoding API permet de transformer les adresses en coordonnées longitude et latitude interprétable par un GPS,  on peut également faire le chemin inverse c'est-à-dire tranformer la longitude et latitude en adresse.
- ### Routes API : calculer la distance réelle par route et le temps estimé. Google met en avant Routes API pour les trajets, et plusieurs anciens services de directions/distance sont désormais legacy ou dépréciés.
- #### Geolocation API : permet de géolocaliser un appareil via un antenne relais ou bien un point d'accès WIFI
- ### Maps JavaScript API : afficher la carte et les marqueurs.
- ### Roads API :  permets de tracer un ittinéraire pris par un utilisateur. il prend des coordonnées GPS brutes et les rattache aux routes connues par Google.
Tu as surtout 2 endpoints utiles pour ton cas : *snapToRoads : pour une suite de points GPS d’un véhicule en mouvement. * nearestRoads : pour un ou plusieurs points indépendants
L’architecture recommandée pour ton projet PHP + JS + MySQL

Le plus propre, c’est cette architecture : 
### Côté chauffeur / véhicule
Le téléphone du chauffeur ou un boîtier GPS envoie toutes les 5 à 15 secondes :
latitude
longitude
date/heure
vitesse éventuelle
identifiant du trajet / véhicule
Côté serveur PHP

### Ton backend :
reçoit les coordonnées,
appelle la Roads API pour corriger la position,
enregistre la position dans MySQL,
expose une route API du style :
GET /api/trajet/vehicule-position.php?id_trajet=123
Côté client

### Le site client :
récupère sa propre position avec navigator.geolocation,
charge la carte Google Maps,
interroge régulièrement ton backend,
affiche :
la position actuelle du véhicule,
sa distance,
éventuellement son temps estimé d’arrivée.
La géolocalisation navigateur fonctionne avec getCurrentPosition() ou watchPosition(), mais elle exige un contexte sécurisé HTTPS et l’autorisation explicite de l’utilisateur

### flux réel de localisation du chauffeur
1. Le chauffeur ouvre une page “Partager ma position”
   ↓
2. Son téléphone demande l’autorisation GPS
   ↓
3. Sa position est envoyée régulièrement dans la base de données
   ↓
4. Le client entre son numéro de réservation / demande
   ↓
5. localiser-trajet.php récupère la dernière position du chauffeur
   ↓
6. La carte affiche le chauffeur en temps réel


clé API MAPS Geocoding : AIzaSyBDGz1y0BX_Ca_YJitOavFu-8_K188MBYQ

CLÉ API MAPS (backend) : AIzaSyDmFDvlGgo1AMnTIv57tiPTfaSfq_NMZwE







### politique de Relance des clients par email : 
1. Définir les cas de relance D’abord, il faut savoir quels événements doivent déclencher une relance.
Exemples très utiles pour ton projet 
 Relance client : 
- client inscrit mais n’a jamais acheté de billet
- client inactif depuis 30 jours
- client n’a pas terminé une réservation
- client a acheté une fois, mais plus rien depuis longtemps
 Relance commerciale : 
promotion sur une destination
nouvelle offre spéciale
réduction temporaire
rappel avant une période de voyage
Relance service : 
- rappeler un départ proche
- rappeler une agence ou disponibilité
- demander un avis après voyage



#### une fois chauffeur validé, il peut proposer un trajet covoiturage.





### Le modèle financier le plus simple pour commencer
Je te conseille au début :
Commission fixe en pourcentage
Exemple :
prix chauffeur proposé : 5000 FCFA
commission plateforme : 10 %
commission = 500 FCFA
chauffeur reçoit 4500 FCFA



### Un agrégateur de paiement (cinePay, Pawpaypal, Paystack, Dojah)
c'est une plateforme qui te permet d’accepter plusieurs moyens de paiement avec une seule intégration :
- Orange Money
- MTN MoMo
- carte bancaire (Visa, Mastercard)
- parfois PayPal, etc.
👉 Tu n’intègres qu’une seule API, et eux gèrent tout derrière
* pour notre application nous avons utiliser PawaPay qui prend en charge Orange Money et MTN Mobile Money Cameroun



#### hébergement du site
on a utilisé Microsoft Azure App Service pour héberger notre application web, ce qui permet d’exécuter notre site PHP sans gérer directement un serveur physique. on a configuré notre environnement de production en y intégrant les variables nécessaires (connexion base de données, API, etc.).
on a également mis en place une base de données Azure Database for MySQL, puis importé nos données depuis notre environnement local afin de rendre l’application fonctionnelle en ligne.
Le déploiement de notre projet s’est fait via un transfert FTP (ou FTPS), en envoyant l’ensemble des fichiers dans le répertoire /site/wwwroot d’Azure.

###  nom de domaine
Ensuite, grâce au GitHub Student Developer Pack, on a obtenu gratuitement un nom de domaine via Name.com (easy-travel.app).
on a configuré les enregistrements DNS (CNAME et TXT) sur Name.com afin de faire pointer ton domaine vers notre application hébergée sur Azure.
Après validation du domaine dans Azure, on a ajouté une liaison SSL avec un certificat managé App Service, ce qui a permis d’activer le protocole HTTPS.
Enfin, notre site est désormais accessible publiquement via une URL personnalisée sécurisée, offrant une meilleure crédibilité et une expérience utilisateur professionnelle




### système de messagerie (client --> chauffeur) après une reservation
- Version simple et fiable : messagerie avec AJAX + MySQL, rafraîchie toutes les 3 à 5 secondes.
- Version avancée : messagerie temps réel avec WebSocket, Socket.IO, Pusher ou Ratchet.
* schéma global de fonctionnement : 
Client choisit un trajet
        ↓
Demande de réservation envoyée
        ↓
Chauffeur accepte ou reçoit la demande
        ↓
Une conversation est créée automatiquement
        ↓
Client et chauffeur peuvent discuter
        ↓
Les messages sont stockés dans MySQL
        ↓
L’autre utilisateur reçoit le message dans l’interface

### flux de paiement du covoiturage
Client demande une place
↓
Réservation créée :
statut_demande = en_attente
statut_paiement = non_paye
↓
Chauffeur accepte
↓
Email au client :
"Votre demande est acceptée, payez maintenant"
↓
Client paie avec Orange Money ou MTN Mobile Money via pawaPay
↓
Callback pawaPay reçu :
paiement = COMPLETED
↓
Réservation confirmée
↓
Client et chauffeur peuvent discuter
↓
Trajet effectué
↓
Paiement chauffeur via payout pawaPay




mot de passe : EasyTravel@2026Mysql!  Alex1995@
nom de connexion de l'admin : easyadmin



### conexion au serveur via filezilla
Hôte : waws-prod-dxb-003.ftp.azurewebsites.windows.net
Nom d’utilisateur : EasyTravel\$EasyTravel