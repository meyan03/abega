<?php
/**
 * Cabinet ABEGA — traitement du formulaire de contact.
 * Fonctionne sur l'hébergement mutualisé OVHcloud (fonction mail() native).
 *
 * RÉGLAGES — seuls ces deux paramètres sont à adapter :
 *  - DESTINATAIRE : adresse qui reçoit les demandes du formulaire.
 *  - DOMAINE      : domaine du site chez OVH (ex. 'avocat-abega.fr', sans « www »).
 *                   Laissé vide, il est déduit automatiquement de l'adresse du site
 *                   (www.exemple.fr -> exemple.fr). L'expéditeur des e-mails sera
 *                   no-reply@DOMAINE : il doit appartenir au domaine hébergé chez OVH,
 *                   sinon les e-mails risquent d'être refusés.
 */
const DESTINATAIRE = 'prosper.abega@wanadoo.fr';
const DOMAINE      = '';

function domaine_site(): string {
    $d = DOMAINE !== '' ? DOMAINE : strtolower((string)($_SERVER['SERVER_NAME'] ?? ''));
    $d = preg_replace('/^www\./', '', $d);
    return preg_match('/^[a-z0-9.-]+\.[a-z]{2,}$/', $d) ? $d : 'localhost.localdomain';
}
define('EXPEDITEUR', 'no-reply@' . domaine_site());

header('Content-Type: application/json; charset=utf-8');
header('X-Robots-Tag: noindex');

function reponse(bool $ok, string $message = '', int $code = 200): void {
    http_response_code($code);
    echo json_encode(['ok' => $ok, 'message' => $message], JSON_UNESCAPED_UNICODE);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    reponse(false, 'Méthode non autorisée.', 405);
}

// Anti-spam : champ invisible rempli = robot. On répond « OK » sans rien envoyer.
if (!empty($_POST['site_web'])) {
    reponse(true);
}

function champ(string $nom, int $max = 200): string {
    $v = trim((string)($_POST[$nom] ?? ''));
    $v = str_replace(["\r", "\0"], '', $v);
    return mb_substr($v, 0, $max);
}

$nom      = champ('nom');
$societe  = champ('societe');
$email    = champ('email');
$tel      = champ('tel', 40);
$adverse  = champ('adverse');
$nature   = champ('nature', 40);
$message  = champ('message', 1500);
$rgpd     = !empty($_POST['rgpd']);

$natures = ['Contentieux', 'Arbitrage', 'Affaires', 'Sport', 'Autre'];

if ($nom === '' || $adverse === '' || $message === '' || !$rgpd
    || !filter_var($email, FILTER_VALIDATE_EMAIL)
    || !in_array($nature, $natures, true)) {
    reponse(false, 'Le message n’a pas pu être transmis. Merci de vérifier les champs signalés ou de contacter le Cabinet par téléphone.', 422);
}

// Empêche toute injection d'en-têtes via les champs sur une ligne.
foreach ([$nom, $societe, $email, $tel, $adverse, $nature] as $v) {
    if (preg_match('/[\n\r]/', $v)) reponse(false, 'Données invalides.', 422);
}

$sujet = 'Site ABEGA — nouvelle demande (' . $nature . ') — ' . $nom;
$corps = "Nouvelle demande reçue depuis le formulaire du site.\n\n"
       . "Nom / Prénom : $nom\n"
       . "Société : " . ($societe ?: '—') . "\n"
       . "E-mail : $email\n"
       . "Téléphone : " . ($tel ?: '—') . "\n"
       . "Partie adverse : $adverse\n"
       . "Nature du dossier : $nature\n"
       . "Consentement RGPD : oui\n"
       . "Date : " . date('d/m/Y H:i') . "\n\n"
       . "Message :\n$message\n";

$entetes = [
    'From' => 'Site Cabinet ABEGA <' . EXPEDITEUR . '>',
    'Reply-To' => $email,
    'Content-Type' => 'text/plain; charset=UTF-8',
    'Content-Transfer-Encoding' => '8bit',
    'MIME-Version' => '1.0',
];

$sujetEncode = '=?UTF-8?B?' . base64_encode($sujet) . '?=';

if (@mail(DESTINATAIRE, $sujetEncode, $corps, $entetes, '-f' . EXPEDITEUR)) {
    reponse(true);
}
reponse(false, 'Le message n’a pas pu être transmis. Merci de contacter le Cabinet par téléphone ou par e-mail.', 500);
