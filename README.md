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
assets/img/                Images et favicon
assets/og-image.jpg        Image de partage (réseaux sociaux)
.htaccess                  HTTPS, 404, cache, compression, en-têtes de sécurité
.ovhconfig                 Version PHP utilisée par OVH (8.2)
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
6. **Formulaire de contact** : dans `contact/envoi.php`, ajustez `DESTINATAIRE` (adresse qui reçoit les demandes) et
   `EXPEDITEUR` (une adresse **du domaine hébergé chez OVH**, sinon les e-mails risquent d'être bloqués). Faites un envoi test.

Déploiement en ligne de commande (alternative), par exemple avec `lftp` :
```bash
lftp -u UTILISATEUR ftp.clusterXXX.hosting.ovh.net -e "mirror -R --exclude .git/ --exclude README.md ./ www/; quit"
```

## Avant la mise en ligne définitive

- **Bandeau « Version de présentation »** : les mentions « À valider » signalent des informations à confirmer par le cabinet.
  Une fois le contenu validé, retirez le bloc `<div class="preview-bar">…</div>` en bas de chaque page et les mentions « À valider ».
- Le domaine `www.avocat-abega.fr` est utilisé dans les balises `canonical`, Open Graph, `sitemap.xml` et `robots.txt` :
  remplacez-le partout si le domaine final est différent.
- Soumettez `sitemap.xml` dans Google Search Console.
