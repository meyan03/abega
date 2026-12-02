<?php
/**
 * Cabinet ABEGA — traitement du formulaire de contact.
 * Fonctionne sur l'hébergement mutualisé OVHcloud (fonction mail() native).
 *
 * À configurer : DESTINATAIRE (adresse qui reçoit les demandes) et EXPEDITEUR
 * (doit être une adresse du domaine hébergé chez OVH, sinon l'envoi peut être refusé).
 */
const DESTINATAIRE = 'pa@abega.fr';
const EXPEDITEUR   = 'no-reply@avocat-abega.fr';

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

// Limite simple : un envoi toutes les 30 secondes par session.
session_start();
if (isset($_SESSION['dernier_envoi']) && time() - $_SESSION['dernier_envoi'] < 30) {
    reponse(false, 'Merci de patienter quelques secondes avant un nouvel envoi.', 429);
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
    $_SESSION['dernier_envoi'] = time();
    reponse(true);
}
reponse(false, 'Le message n’a pas pu être transmis. Merci de contacter le Cabinet par téléphone ou par e-mail.', 500);
