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
assets/js/main.js          Menu mobile, en-tête, formulaire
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

## Déploiement sur OVHcloud (hébergement mutualisé)

1. **Espace client OVH** → *Web Cloud* → *Hébergements* → votre hébergement → onglet **FTP – SSH** :
   notez le serveur FTP (`ftp.clusterXXX.hosting.ovh.net`), l'identifiant et (ré)initialisez le mot de passe.
2. Avec **FileZilla** (ou tout client FTP/SFTP), connectez-vous et ouvrez le dossier **`www/`**.
3. Supprimez la page par défaut d'OVH si elle existe (`www/index.html`), puis **envoyez tout le contenu du dépôt dans `www/`**
   (y compris les fichiers cachés `.htaccess` et `.ovhconfig` ; inutile d'envoyer `.git/` et `README.md`).
4. Onglet **Multisite** : vérifiez que le domaine pointe vers le dossier `www`.
5. Onglet **Informations générales** → *Certificat SSL* : activez **Let's Encrypt** (gratuit). Le `.htaccess` redirige ensuite automatiquement vers `https://`.
6. **Formulaire de contact** : les demandes partent vers `prosper.abega@wanadoo.fr`. Faites un envoi test une fois le site en ligne
   (pensez à vérifier les spams la première fois).

Déploiement en ligne de commande (alternative), par exemple avec `lftp` :
```bash
lftp -u UTILISATEUR ftp.clusterXXX.hosting.ovh.net -e "mirror -R --exclude .git/ --exclude README.md ./ www/; quit"
```

## Nom de domaine

Le site utilise provisoirement **`avocat-abega.fr`** (domaine de la maquette). Quand le domaine définitif est connu :

1. **Pages du site** (balises `canonical` et Open Graph, `sitemap.xml`, `robots.txt`, `.htaccess`) — un seul script :
   ```bash
   ./changer-domaine.sh mon-domaine.fr      # sans « www » ni « https:// »
   ```
   Sous Windows sans terminal bash : dans VS Code, « Rechercher et remplacer » dans tout le dossier `avocat-abega.fr` → `mon-domaine.fr`.
2. **Formulaire de contact** (`contact/envoi.php`, en haut du fichier) : rien à faire. L'adresse d'expédition
   `no-reply@<domaine>` est déduite automatiquement de l'adresse du site. Pour la forcer, renseignez `DOMAINE`
   (ex. `const DOMAINE = 'mon-domaine.fr';`). L'adresse qui reçoit les demandes se règle dans `DESTINATAIRE`.

## Confidentialité et cookies

Le site ne dépose aucun cookie et n'appelle aucun service tiers (polices hébergées localement, pas de statistiques) :
aucun bandeau de consentement n'est donc nécessaire. Si vous ajoutez un outil de statistiques (Google Analytics…),
il faudra ajouter un bandeau de consentement et mettre à jour la page Cookies.
