# Site du Cabinet ABEGA

Site vitrine du Cabinet ABEGA (contentieux, arbitrage, droit des affaires, droit du sport — Marseille).
Site **statique** (HTML / CSS / JS sans dépendance ni étape de build) + un petit script PHP pour le formulaire de contact.

## Arborescence

```
index.html                 Accueil
cabinet/ parcours/ …       Une page par dossier (index.html)
404.html                   Page d'erreur (branchée via .htaccess)
contact/envoi.php          Envoi du formulaire de contact par e-mail (PHP mail())
assets/css/style.css       Feuille de style unique
assets/js/main.js          Menu mobile, en-tête, formulaire, module de rendez-vous
assets/js/rendez-vous.js   Adresse de la page de réservation Google Agenda (seul réglage)
assets/css/fonts.css       Polices auto-hébergées (aucun appel à Google)
assets/fonts/              Fichiers de polices (Inter, Libre Baskerville)
assets/img/                Images et favicon
assets/og-image.jpg        Image de partage (réseaux sociaux)
.htaccess                  HTTPS, 404, cache, compression, en-têtes de sécurité
.ovhconfig                 Version PHP utilisée par OVH (8.2)
changer-domaine.sh         Remplace le nom de domaine dans tout le site
robots.txt, sitemap.xml    Référencement
```

## Tester en local

```bash
php -S localhost:8080          # avec le formulaire (l'envoi d'e-mail échouera en local, c'est normal)
# ou
python3 -m http.server 8080    # sans PHP
```
Puis ouvrir http://localhost:8080

## Prise de rendez-vous en ligne (Google Agenda)

Les visiteurs peuvent réserver un créneau dans l'agenda Google de Maître ABEGA, depuis la page Contact
(section `#rendez-vous`) et les boutons « Prendre rendez-vous » de l'accueil et des pages intérieures.
**Tant qu'aucune adresse n'est réglée, ces boutons sont masqués** et la page Contact invite à appeler le secrétariat.

Le calendrier Google n'est chargé qu'après un clic du visiteur (« Afficher les créneaux ») : aucun cookie Google
n'est déposé sans son accord, donc pas besoin de bandeau cookies. Les pages Cookies et Confidentialité en tiennent compte.

### 1. Créer la page de réservation (à faire par Maître ABEGA, sur ordinateur)

1. Ouvrir [Google Agenda](https://calendar.google.com) avec le compte Google qui porte son agenda.
2. **Créer** (en haut à gauche) → **Agenda de rendez-vous** (*Appointment schedule*).
3. Renseigner : titre (ex. « Rendez-vous au Cabinet ABEGA »), durée (ex. 45 min), disponibilités
   (ex. lun.–ven. 9h–12h30 et 14h–18h30), puis dans les réglages : délai minimal avant réservation,
   nombre maximal de rendez-vous par jour, temps de pause entre deux rendez-vous. Cliquer sur **Suivant**.
4. Lieu : « En personne — 39 rue Paradis, 13001 Marseille », et/ou visioconférence Google Meet, et/ou téléphone.
   Formulaire de réservation : garder nom et e-mail, ajouter le téléphone si souhaité. Cliquer sur **Enregistrer**.
   Les créneaux déjà occupés dans son agenda ne seront pas proposés.

### 2. Récupérer l'adresse

Dans Google Agenda, à gauche sous **Pages de réservation**, survoler la page → **Options** (⋮) →
**Options de partage** → **Intégration sur un site Web** → **Page de réservation intégrée** → **Copier le code**.
Dans le code copié, prendre l'adresse entre les guillemets de `src="…"`
(elle ressemble à `https://calendar.google.com/calendar/appointments/schedules/AcZssZ…?gv=true`).
À défaut, le simple lien (**Copier le lien**, `https://calendar.app.google/…`) fonctionne aussi pour ouvrir la page.

### 3. Brancher l'adresse sur le site

Ouvrir `assets/js/rendez-vous.js` et coller l'adresse entre les guillemets :

```js
window.ABEGA_RDV_URL = 'https://calendar.google.com/calendar/appointments/schedules/AcZssZ…?gv=true';
```

Committer et pousser sur `main` : le site se met à jour au prochain déploiement OVH. Ce fichier n'est jamais mis
en cache par les navigateurs (voir `.htaccess`). Pour retirer la réservation en ligne, remettre `''`.

> Si `style.css` ou `main.js` sont modifiés plus tard, changer le `?v=…` de leurs balises dans les pages HTML pour
> que les visiteurs récupèrent la nouvelle version (ces fichiers sont mis en cache un mois).

## Mise en ligne sur OVHcloud — Hébergement Perso + domaine cabinet-abega.fr

Le site est déjà configuré pour **https://www.cabinet-abega.fr**. Le formulaire envoie les demandes à
**pa@wanadoo.fr**, depuis l'adresse **contact@cabinet-abega.fr**.

### 1. Vérifier le domaine et l'hébergement

Dans l'[espace client OVH](https://www.ovh.com/manager/) → **Web Cloud** :
- **Noms de domaine → cabinet-abega.fr** : le domaine doit être *actif*. S'il a été commandé avec l'hébergement,
  la zone DNS pointe déjà vers celui-ci (sinon : onglet *Zone DNS*, vérifiez les entrées `A` de `cabinet-abega.fr`
  et `www.cabinet-abega.fr`). La propagation DNS peut prendre jusqu'à 24 h.
- **Hébergements → votre hébergement → onglet Multisite** : `cabinet-abega.fr` **et** `www.cabinet-abega.fr`
  doivent être présents, avec le dossier racine **`www`**. Ajoutez celui qui manque (bouton *Ajouter un domaine ou sous-domaine*).

### 2. Envoyer les fichiers par FTP

1. Onglet **FTP – SSH** de l'hébergement : notez le **serveur FTP** (`ftp.clusterXXX.hosting.ovh.net`), le
   **login FTP**, et cliquez sur *Modifier le mot de passe* pour en définir un.
2. Installez **FileZilla** (gratuit) → *Fichier › Gestionnaire de sites* → nouveau site :
   protocole **FTP**, hôte = serveur FTP, port **21**, chiffrement *« Connexion FTP explicite sur TLS si disponible »*,
   identifiant et mot de passe ci-dessus.
3. Une fois connecté, ouvrez le dossier **`www/`** à droite (côté serveur) et supprimez la page d'attente OVH
   (`index.html` et éventuel dossier par défaut).
4. Dans FileZilla, activez l'affichage des fichiers cachés (*Serveur › Forcer l'affichage des fichiers cachés*), puis
   glissez **tout le contenu du dépôt** dans `www/`, y compris **`.htaccess`** et **`.ovhconfig`**.
   Inutile d'envoyer `.git/`, `README.md` et `changer-domaine.sh`.
5. Ouvrez `http://cabinet-abega.fr` : le site doit s'afficher.

Alternative en ligne de commande :
```bash
lftp -u LOGIN_FTP ftp.clusterXXX.hosting.ovh.net -e "mirror -R --exclude .git/ --exclude README.md --exclude changer-domaine.sh ./ www/; quit"
```

### 3. Activer le HTTPS

1. Onglet **Multisite** : pour chacune des lignes `cabinet-abega.fr` et `www.cabinet-abega.fr`, cliquez sur `…` →
   *Modifier* et cochez **SSL**.
2. Onglet **Informations générales** → *Certificat SSL* → **Commander un certificat** → **Let's Encrypt** (gratuit,
   inclus dans l'offre Perso). Si le certificat existe déjà, cliquez sur *Régénérer* après avoir coché SSL dans le Multisite.
3. Comptez quelques minutes à quelques heures. Ensuite, `https://www.cabinet-abega.fr` affiche le cadenas, et le
   `.htaccess` redirige automatiquement `http://…` et `cabinet-abega.fr` vers **`https://www.cabinet-abega.fr`**.

> Si le site affiche une erreur de redirection avant que le certificat soit actif, attendez la fin de l'activation SSL.

### 4. Créer l'adresse contact@cabinet-abega.fr (expéditeur du formulaire)

Le formulaire envoie les e-mails **depuis** `contact@cabinet-abega.fr` **vers** `pa@wanadoo.fr`. L'adresse
d'expédition doit exister sur le domaine, sinon les messages risquent d'être rejetés ou classés en spam.

1. **Web Cloud → E-mails** → `cabinet-abega.fr` (l'offre e-mail est incluse avec l'Hébergement Perso ; si elle
   n'apparaît pas, activez la solution **MX Plan** fournie avec l'hébergement).
2. Onglet **Comptes e-mail** → **Créer une adresse e-mail** → `contact` @cabinet-abega.fr, avec un mot de passe.
3. Recommandé : dans cette adresse, ajoutez une **redirection** vers `pa@wanadoo.fr` (onglet *Redirections*), pour que
   les réponses éventuelles envoyées à `contact@cabinet-abega.fr` arrivent aussi dans la boîte du cabinet.

Les adresses se règlent en haut de `contact/envoi.php` (`DESTINATAIRE` et `EXPEDITEUR`).

### 5. Tester

- Parcourir les pages, vérifier la page 404 (`https://www.cabinet-abega.fr/page-inexistante`).
- Envoyer une demande depuis **Contact** : elle doit arriver sur `pa@wanadoo.fr` dans les minutes qui suivent
  (vérifier le dossier *Courrier indésirable* la première fois ; le bouton « Répondre » répond directement au visiteur).
- Déclarer le site dans [Google Search Console](https://search.google.com/search-console) et y soumettre
  `https://www.cabinet-abega.fr/sitemap.xml`.

### Mettre à jour le site plus tard

Modifiez les fichiers, poussez sur GitHub, puis renvoyez par FTP **uniquement les fichiers modifiés** dans `www/`.

## Changer de nom de domaine

Si le domaine change un jour : `./changer-domaine.sh nouveau-domaine.fr` (sans « www » ni « https:// »). Le script met à
jour les balises `canonical` / Open Graph, `sitemap.xml`, `robots.txt`, `.htaccess` et l'expéditeur de `contact/envoi.php`.
Sous Windows sans bash : « Rechercher et remplacer » dans tout le dossier avec VS Code (`cabinet-abega.fr` → nouveau domaine).

## Confidentialité et cookies

Le site ne dépose aucun cookie et n'appelle aucun service tiers (polices hébergées localement, pas de statistiques).
Seul le module de rendez-vous Google Agenda contacte Google, et uniquement après un clic du visiteur, qui vaut accord :
aucun bandeau de consentement n'est donc nécessaire. Si vous ajoutez un outil de statistiques (Google Analytics…),
il faudra ajouter un bandeau de consentement et mettre à jour la page Cookies.
