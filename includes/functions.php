<?php
/**
 * RSH-LS – Hilfsfunktionen
 */
if (!defined('RSH_APP')) {
    http_response_code(403);
    exit('Direktzugriff nicht erlaubt.');
}

/** HTML-sicher ausgeben */
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

/** Gibt ein kleines, konsistentes SVG-Icon zurück (ersetzt die früheren Emoji/Unicode-Symbole). */
function icon(string $name, string $class = ''): string
{
    $paths = [
        'home'          => '<path d="M3 11.5 12 4l9 7.5"/><path d="M5 10v9a1 1 0 0 0 1 1h4v-6h4v6h4a1 1 0 0 0 1-1v-9"/>',
        'mail'          => '<path d="M3 6h18v12H3V6Z"/><path d="m3 7 9 6 9-6"/>',
        'inbox'         => '<path d="M3 12h4l2 3h6l2-3h4"/><path d="M5.5 5h13l2.5 7v6a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1v-6l2.5-7Z"/>',
        'box'           => '<path d="M21 8 12 3 3 8l9 5 9-5Z"/><path d="M3 8v9l9 5 9-5V8M12 13v9"/>',
        'list'          => '<path d="M9 6h11M9 12h11M9 18h11"/><path d="M4.5 6h.01M4.5 12h.01M4.5 18h.01"/>',
        'calendar'      => '<rect x="3.5" y="5" width="17" height="16" rx="2"/><path d="M8 3v4M16 3v4M3.5 10h17"/>',
        'swap'          => '<path d="m7 4-4 4 4 4M3 8h12M17 20l4-4-4-4M21 16H9"/>',
        'check-square'  => '<rect x="3.5" y="3.5" width="17" height="17" rx="2.5"/><path d="m8 12 3 3 5-6"/>',
        'alert-triangle'=> '<path d="M12 4 2.5 20h19L12 4Z"/><path d="M12 10v4.5M12 17.2h.01"/>',
        'wrench'        => '<path d="M14.7 6.3a4 4 0 0 0-5.6 4.9L3 17.3 6.7 21l6.1-6.1a4 4 0 0 0 4.9-5.6l-2.6 2.6-2.8-.6-.6-2.8 2.6-2.6Z"/>',
        'users'         => '<circle cx="9" cy="8" r="3.3"/><path d="M3 20c0-3.3 2.7-6 6-6s6 2.7 6 6"/><path d="M16.2 4.5a3.3 3.3 0 0 1 0 6.4M20 20c0-2.8-2-5.1-4.6-5.8"/>',
        'bar-chart'     => '<path d="M5 20V10M12 20V4M19 20v-6"/><path d="M3 20h18"/>',
        'clock'         => '<circle cx="12" cy="12" r="8.5"/><path d="M12 7.5V12l3.2 2"/>',
        'settings'      => '<circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .3 1.8l.1.1a2 2 0 1 1-2.8 2.8l-.1-.1a1.65 1.65 0 0 0-1.8-.3 1.65 1.65 0 0 0-1 1.5V21a2 2 0 1 1-4 0v-.1a1.65 1.65 0 0 0-1.1-1.5 1.65 1.65 0 0 0-1.8.3l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1a1.65 1.65 0 0 0 .3-1.8 1.65 1.65 0 0 0-1.5-1H3a2 2 0 1 1 0-4h.1a1.65 1.65 0 0 0 1.5-1 1.65 1.65 0 0 0-.3-1.8l-.1-.1a2 2 0 1 1 2.8-2.8l.1.1a1.65 1.65 0 0 0 1.8.3H9a1.65 1.65 0 0 0 1-1.5V3a2 2 0 1 1 4 0v.1a1.65 1.65 0 0 0 1 1.5 1.65 1.65 0 0 0 1.8-.3l.1-.1a2 2 0 1 1 2.8 2.8l-.1.1a1.65 1.65 0 0 0-.3 1.8V9c.2.6.7 1.1 1.5 1.1H21a2 2 0 1 1 0 4h-.1a1.65 1.65 0 0 0-1.5 1Z"/>',
        'bell'          => '<path d="M18 16v-5a6 6 0 1 0-12 0v5l-1.6 2.4A1 1 0 0 0 5.2 20h13.6a1 1 0 0 0 .8-1.6L18 16Z"/><path d="M10 20a2 2 0 0 0 4 0"/>',
        'camera'        => '<path d="M4 8h3l1.6-2.4A1 1 0 0 1 9.5 5h5a1 1 0 0 1 .9.6L16 8h4a1 1 0 0 1 1 1v9a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V9a1 1 0 0 1 1-1Z"/><circle cx="12" cy="13.5" r="3.3"/>',
        'search'        => '<circle cx="10.8" cy="10.8" r="6.8"/><path d="m20 20-4.3-4.3"/>',
        'check'         => '<path d="M20 6 9 17l-5-5"/>',
        'x'             => '<path d="M6 6l12 12M18 6L6 18"/>',
        'chevron-left'  => '<path d="M15 5 7 12l8 7"/>',
        'chevron-right' => '<path d="M9 5l8 7-8 7"/>',
        'download'      => '<path d="M12 4v11m0 0 4-4m-4 4-4-4"/><path d="M5 19.5h14"/>',
        'undo'          => '<path d="M7 10H3V6"/><path d="M3.5 14A8 8 0 1 0 6 6.3L3 10"/>',
        'zap'           => '<path d="M12 3 4 14h6l-1 7 9-11h-6l1-7Z"/>',
        'package'       => '<path d="M21 8 12 3 3 8l9 5 9-5Z"/><path d="M3 8v9l9 5 9-5V8M12 13v9"/>',
        'dot'           => '<circle cx="12" cy="12" r="5"/>',
        'hamburger'     => '<path d="M3 6h18M3 12h18M3 18h18"/>',
    ];
    $p = $paths[$name] ?? $paths['dot'];
    $cls = $class !== '' ? ' class="' . e($class) . '"' : '';
    return '<svg' . $cls . ' viewBox="0 0 24 24" width="1em" height="1em" fill="none" stroke="currentColor" '
        . 'stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">' . $p . '</svg>';
}

/** Absolute URL relativ zur Anwendung erzeugen */
function url(string $path): string
{
    return BASE_URL . '/' . ltrim($path, '/');
}

/** Voll qualifizierte URL (mit Schema + Host) – nötig für QR-Codes, die extern gescannt werden. */
function full_url(string $path): string
{
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    return $scheme . '://' . $host . url($path);
}

/** Ziel nach dem Login: Kiosk-Rollen kommen immer direkt auf ihre eigene Oberfläche. */
function home_path(): string
{
    $user = current_user();
    if (!$user) {
        return 'public/dashboard.php';
    }
    if ($user['role'] === 'lager_terminal') {
        return 'terminal/index.php';
    }
    if ($user['role'] === 'werkstatt') {
        return 'modules/werkstatt/index.php';
    }
    return 'public/dashboard.php';
}

function redirect(string $path): void
{
    header('Location: ' . url($path));
    exit;
}

/** Flash-Meldungen über die Session */
function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function get_flashes(): array
{
    $flashes = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $flashes;
}

function format_date(?string $date): string
{
    if (empty($date) || $date === '0000-00-00') {
        return '–';
    }
    $ts = strtotime($date);
    return $ts ? date('d.m.Y', $ts) : '–';
}

function format_datetime(?string $datetime): string
{
    if (empty($datetime) || $datetime === '0000-00-00 00:00:00') {
        return '–';
    }
    $ts = strtotime($datetime);
    return $ts ? date('d.m.Y H:i', $ts) : '–';
}

/** Nächste freie Inventarnummer, z.B. RSH-0042 */
function generate_inventory_number(): string
{
    $pdo = db();
    for ($i = 0; $i < 50; $i++) {
        $stmt = $pdo->query('SELECT MAX(CAST(SUBSTR(inventory_number, ' . (strlen(INVENTORY_PREFIX) + 1) . ') AS INTEGER)) AS max_num FROM devices');
        $max = (int)($stmt->fetch()['max_num'] ?? 0);
        $candidate = INVENTORY_PREFIX . str_pad((string)($max + 1 + $i), INVENTORY_DIGITS, '0', STR_PAD_LEFT);
        $check = $pdo->prepare('SELECT COUNT(*) FROM devices WHERE inventory_number = ?');
        $check->execute([$candidate]);
        if ((int)$check->fetchColumn() === 0) {
            return $candidate;
        }
    }
    return INVENTORY_PREFIX . uniqid();
}

/** Nächste Auftragsnummer im Format JAHR-NNN, z.B. 2026-041 */
function generate_order_number(): string
{
    $pdo  = db();
    $year = date('Y');
    $stmt = $pdo->prepare("SELECT order_number FROM orders WHERE order_number LIKE ? ORDER BY id DESC LIMIT 1");
    $stmt->execute([$year . '-%']);
    $last = $stmt->fetchColumn();
    $next = 1;
    if ($last && preg_match('/-(\d+)$/', $last, $m)) {
        $next = (int)$m[1] + 1;
    }
    return $year . '-' . str_pad((string)$next, 3, '0', STR_PAD_LEFT);
}

/** Nächste Ausleih-ID für eine Schnellausgabe (ohne Auftrag), Format SA-JAHR-NNN. */
function generate_quick_checkout_code(): string
{
    $pdo  = db();
    $year = date('Y');
    $stmt = $pdo->prepare("SELECT code FROM quick_checkouts WHERE code LIKE ? ORDER BY id DESC LIMIT 1");
    $stmt->execute(['SA-' . $year . '-%']);
    $last = $stmt->fetchColumn();
    $next = 1;
    if ($last && preg_match('/-(\d+)$/', $last, $m)) {
        $next = (int)$m[1] + 1;
    }
    return 'SA-' . $year . '-' . str_pad((string)$next, 3, '0', STR_PAD_LEFT);
}

/**
 * Live berechnete Warnungen fürs Dashboard (keine eigene Tabelle nötig):
 * überfällige Rückgaben, unvollständige Rückgaben, fällige Wartungen,
 * dringende offene Defekte.
 * @return array<int, array{level:string, message:string, url:string}>
 */
function get_warnings(): array
{
    $pdo = db();
    $today = date('Y-m-d');
    $warnings = [];

    $stmt = $pdo->prepare(
        "SELECT id, order_number, title, teardown_date FROM orders
         WHERE teardown_date IS NOT NULL AND teardown_date != '' AND teardown_date < ?
           AND status NOT IN ('abgeschlossen','storniert')
         ORDER BY teardown_date"
    );
    $stmt->execute([$today]);
    foreach ($stmt as $o) {
        $warnings[] = [
            'level'   => 'danger',
            'message' => 'Rückgabe überfällig: Auftrag #' . $o['order_number'] . ' „' . $o['title']
                . '“ – Abbau war am ' . format_date($o['teardown_date']),
            'url'     => 'modules/auftraege/auftrag.php?id=' . $o['id'],
        ];
    }

    $stmt = $pdo->prepare(
        "SELECT od.device_id, od.missing_notes, d.inventory_number, d.name AS device_name, o.order_number
         FROM order_devices od
         JOIN devices d ON d.id = od.device_id
         JOIN orders o ON o.id = od.order_id
         WHERE od.status = 'zurueckgegeben' AND od.complete = 0 AND od.returned_at >= ?
         ORDER BY od.returned_at DESC"
    );
    $stmt->execute([date('Y-m-d H:i:s', strtotime('-14 days'))]);
    foreach ($stmt as $od) {
        $warnings[] = [
            'level'   => 'warn',
            'message' => 'Rückgabe unvollständig: ' . $od['inventory_number'] . ' (' . $od['device_name']
                . ') aus Auftrag #' . $od['order_number'] . ($od['missing_notes'] ? ' – fehlt: ' . $od['missing_notes'] : ''),
            'url'     => 'modules/lager/geraet.php?id=' . $od['device_id'],
        ];
    }

    $stmt = $pdo->prepare(
        "SELECT id, inventory_number, name, next_maintenance_date FROM devices
         WHERE next_maintenance_date IS NOT NULL AND next_maintenance_date != '' AND next_maintenance_date <= ?
           AND status != 'aussortiert'
         ORDER BY next_maintenance_date"
    );
    $stmt->execute([$today]);
    foreach ($stmt as $d) {
        $warnings[] = [
            'level'   => 'warn',
            'message' => 'Wartung fällig: ' . $d['inventory_number'] . ' (' . $d['name']
                . ') seit ' . format_date($d['next_maintenance_date']),
            'url'     => 'modules/lager/geraet.php?id=' . $d['id'],
        ];
    }

    $stmt = $pdo->query(
        "SELECT f.id, d.inventory_number, d.name AS device_name
         FROM defects f JOIN devices d ON d.id = f.device_id
         WHERE f.status != 'behoben' AND f.priority = 'dringend'
         ORDER BY f.created_at"
    );
    foreach ($stmt as $f) {
        $warnings[] = [
            'level'   => 'danger',
            'message' => 'Dringender Defekt: ' . $f['inventory_number'] . ' (' . $f['device_name'] . ')',
            'url'     => 'modules/defekte/defekt.php?id=' . $f['id'],
        ];
    }

    return $warnings;
}

/** Aktion im Audit-Log protokollieren */
function log_activity(string $action, string $entityType, ?int $entityId = null, ?string $details = null): void
{
    $user = current_user();
    $stmt = db()->prepare(
        'INSERT INTO activity_log (user_id, action, entity_type, entity_id, details) VALUES (?, ?, ?, ?, ?)'
    );
    $stmt->execute([$user['id'] ?? null, $action, $entityType, $entityId, $details]);
}

/** Lesbare Labels für Status-Enums */
function device_status_label(string $status): string
{
    $labels = [
        'verfuegbar'  => 'Verfügbar',
        'reserviert'  => 'Reserviert',
        'ausgegeben'  => 'Ausgegeben',
        'defekt'      => 'Defekt',
        'wartung'     => 'Wartung',
        'in_reparatur' => 'In Reparatur (Werkstatt)',
        'verloren'    => 'Verloren',
        'aussortiert' => 'Aussortiert',
    ];
    return $labels[$status] ?? $status;
}

function order_status_label(string $status): string
{
    $labels = [
        'entwurf'               => 'Entwurf',
        'geplant'                => 'Geplant',
        'vorbereitung'           => 'Vorbereitung',
        'bereit_zur_ausgabe'     => 'Bereit zur Ausgabe',
        'ausgegeben'             => 'Ausgegeben',
        'im_einsatz'             => 'Im Einsatz',
        'rueckgabe_ausstehend'   => 'Rückgabe ausstehend',
        'abgeschlossen'          => 'Abgeschlossen',
        'storniert'              => 'Storniert',
    ];
    return $labels[$status] ?? $status;
}

function event_status_label(string $status): string
{
    $labels = [
        'geplant'       => 'Geplant',
        'vorbereitung'  => 'Vorbereitung',
        'laeuft'        => 'Läuft',
        'abgeschlossen' => 'Abgeschlossen',
        'storniert'     => 'Storniert',
    ];
    return $labels[$status] ?? $status;
}

function role_label(string $role): string
{
    $labels = [
        'technikleitung'        => 'Technikleitung',
        'lagerleitung'           => 'Lagerleitung',
        'mitarbeiter'            => 'Mitarbeiter',
        'veranstaltungsleitung'  => 'Veranstaltungsleitung',
        'lager_terminal'         => 'Lager-Terminal',
        'werkstatt'              => 'Werkstatt',
        'gast'                   => 'Gast',
    ];
    return $labels[$role] ?? $role;
}

/** CSS-Klasse für Status-Badges */
function status_class(string $status): string
{
    $map = [
        'verfuegbar' => 'ok', 'ausgegeben' => 'info', 'reserviert' => 'warn',
        'defekt' => 'danger', 'wartung' => 'warn', 'in_reparatur' => 'warn',
        'verloren' => 'danger', 'aussortiert' => 'muted',
        'entwurf' => 'muted', 'geplant' => 'info', 'vorbereitung' => 'warn',
        'bereit_zur_ausgabe' => 'info', 'im_einsatz' => 'ok', 'rueckgabe_ausstehend' => 'warn',
        'abgeschlossen' => 'ok', 'storniert' => 'danger',
        'laeuft' => 'ok',
    ];
    return $map[$status] ?? 'muted';
}

function input(string $key, $default = ''): string
{
    return trim((string)($_POST[$key] ?? $_GET[$key] ?? $default));
}

/** Benachrichtigung für einen Mitarbeiter anlegen (z.B. Melder bei behobenem Defekt). */
function create_notification(int $userId, string $title, string $message, string $url = ''): void
{
    db()->prepare('INSERT INTO notifications (user_id, title, message, url) VALUES (?, ?, ?, ?)')
        ->execute([$userId, $title, $message, $url ?: null]);
}

function count_unread_notifications(int $userId): int
{
    $stmt = db()->prepare('SELECT COUNT(*) FROM notifications WHERE user_id = ? AND read_at IS NULL');
    $stmt->execute([$userId]);
    return (int)$stmt->fetchColumn();
}

/** Generische Einstellung lesen (z.B. Benachrichtigungs-E-Mail-Adressen), leerer String falls nicht gesetzt. */
function get_setting(string $key, string $default = ''): string
{
    $stmt = db()->prepare('SELECT value FROM app_settings WHERE key = ?');
    $stmt->execute([$key]);
    $value = $stmt->fetchColumn();
    return $value !== false && $value !== null ? $value : $default;
}

function set_setting(string $key, string $value): void
{
    db()->prepare(
        'INSERT INTO app_settings (key, value) VALUES (?, ?)
         ON CONFLICT(key) DO UPDATE SET value = excluded.value'
    )->execute([$key, $value]);
}

/** Eine Einstellung mit komma-/semikolongetrennten E-Mail-Adressen als Liste gültiger Adressen lesen. */
function get_setting_emails(string $key): array
{
    $raw = get_setting($key);
    $parts = preg_split('/[,;]+/', $raw) ?: [];
    $emails = [];
    foreach ($parts as $part) {
        $part = trim($part);
        if ($part !== '' && filter_var($part, FILTER_VALIDATE_EMAIL)) {
            $emails[] = $part;
        }
    }
    return array_values(array_unique($emails));
}

/** Den als Bereichsleiter für einen Bereich (licht/ton/sonstiges) hinterlegten Nutzer holen, oder null. */
function get_bereichsleiter(string $bereich): ?array
{
    $userId = (int)get_setting('bereichsleiter_' . $bereich . '_user_id');
    if ($userId <= 0) {
        return null;
    }
    $stmt = db()->prepare('SELECT * FROM users WHERE id = ? AND active = 1');
    $stmt->execute([$userId]);
    $user = $stmt->fetch();
    return $user ?: null;
}
