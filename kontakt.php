<?php
// Kontaktformular von kontakt.html und en/kontakt.html.
// Sendet eine Nachricht per mail() an die feste Adresse aus dem Impressum.
// Gespeichert wird nichts ausser einer stündlich wechselnden, gekürzten
// Prüfsumme der IP-Adresse (Begrenzung gegen Massenversand), die nach
// spätestens einer Stunde aus der Temp-Datei fällt.

const RECIPIENT = 'info@crabucate.de';
const SENDER    = 'info@crabucate.de';
const PER_IP    = 3;   // Nachrichten pro IP und Stunde
const GLOBAL_MAX = 30; // Nachrichten insgesamt pro Stunde

$lang = (($_POST['lang'] ?? '') === 'en') ? 'en' : 'de';
$page = $lang === 'en' ? '/en/kontakt.html' : '/kontakt.html';

function back(string $page, string $anchor): void {
    header('Location: https://crabucate.de' . $page . '#' . $anchor, true, 303);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Location: https://crabucate.de' . $page, true, 303);
    exit;
}

// Nur Formulare von der eigenen Seite.
$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
if ($origin !== '' && $origin !== 'https://crabucate.de') {
    back($page, 'fehler');
}

// Honeypot: Menschen sehen das Feld nicht. Bots bekommen scheinbar Erfolg.
if (trim((string)($_POST['website'] ?? '')) !== '') {
    back($page, 'gesendet');
}

$name    = trim((string)($_POST['name'] ?? ''));
$email   = trim((string)($_POST['email'] ?? ''));
$message = trim((string)($_POST['message'] ?? ''));

// Steuerzeichen raus, im Namen auch Zeilenumbrüche (er landet im Betreff).
$name    = preg_replace('/[\x00-\x1F\x7F]/u', '', $name) ?? '';
$message = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $message) ?? '';

$valid = mb_strlen($name) <= 100
    && mb_strlen($email) <= 254
    && filter_var($email, FILTER_VALIDATE_EMAIL) !== false
    && !preg_match('/[\r\n]/', $email)
    && mb_strlen($message) >= 1
    && mb_strlen($message) <= 5000;
if (!$valid) {
    back($page, 'ungueltig');
}

// Begrenzung gegen Massenversand.
$ip   = (string)($_SERVER['REMOTE_ADDR'] ?? '');
$key  = substr(hash('sha256', $ip . '|' . gmdate('Y-m-d-H') . '|' . __FILE__), 0, 16);
$file = rtrim(sys_get_temp_dir(), '/') . '/crabucate-kontakt-limit.json';
$now  = time();
$fh   = @fopen($file, 'c+');
if ($fh !== false && flock($fh, LOCK_EX)) {
    $data = json_decode(stream_get_contents($fh) ?: '[]', true);
    if (!is_array($data)) { $data = []; }
    $total = 0;
    foreach ($data as $k => $times) {
        $times = array_values(array_filter((array)$times, function ($t) use ($now) { return is_int($t) && $t > $now - 3600; }));
        if ($times) { $data[$k] = $times; $total += count($times); } else { unset($data[$k]); }
    }
    $mine = $data[$key] ?? [];
    if (count($mine) >= PER_IP || $total >= GLOBAL_MAX) {
        flock($fh, LOCK_UN); fclose($fh);
        back($page, 'limit');
    }
    $mine[] = $now;
    $data[$key] = $mine;
    ftruncate($fh, 0); rewind($fh);
    fwrite($fh, json_encode($data));
    fflush($fh); flock($fh, LOCK_UN); fclose($fh);
}

$subject = 'Kontaktformular crabucate.de' . ($name !== '' ? ' – ' . $name : '');
$body = "Name: " . ($name !== '' ? $name : '(nicht angegeben)') . "\n"
      . "E-Mail: " . $email . "\n"
      . "Seite: " . ($lang === 'en' ? 'en/kontakt.html' : 'kontakt.html') . "\n\n"
      . $message . "\n";

$headers = implode("\r\n", [
    'From: crabucate.de <' . SENDER . '>',
    'Reply-To: ' . $email,
    'MIME-Version: 1.0',
    'Content-Type: text/plain; charset=UTF-8',
    'Content-Transfer-Encoding: 8bit',
]);

mb_internal_encoding('UTF-8');
$ok = mail(RECIPIENT, mb_encode_mimeheader($subject, 'UTF-8', 'Q'), $body, $headers, '-f' . SENDER);

back($page, $ok ? 'gesendet' : 'fehler');
