<?php
/**
 * One-time (idempotent) migration: every website form lands in the single `bookings` table.
 *   - adds source / service / page_url columns
 *   - splits "Service required: X | message" of old rows into service + msg
 *   - copies the old `contacts` rows in as source "Contact Page"
 *
 * Run:  php app/Database/enquiries_migration.php
 */
$db = new PDO('sqlite:' . dirname(__DIR__, 2) . '/writable/database.sqlite');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$cols = array_column($db->query('PRAGMA table_info(bookings)')->fetchAll(PDO::FETCH_ASSOC), 'name');
foreach (['source', 'service', 'page_url'] as $c) {
    if (!in_array($c, $cols, true)) {
        $db->exec("ALTER TABLE bookings ADD COLUMN $c TEXT");
    }
}

$db->beginTransaction();

// Old booking rows (before the `source` column existed)
$rows = $db->query("SELECT id, msg FROM bookings WHERE source IS NULL")->fetchAll(PDO::FETCH_ASSOC);
$up = $db->prepare('UPDATE bookings SET source = ?, service = ?, msg = ? WHERE id = ?');
foreach ($rows as $r) {
    $service = '';
    $msg     = (string) $r['msg'];
    if (preg_match('/^Service required:\s*(.*?)(?:\s*\|\s*(.*))?$/su', $msg, $m)) {
        $service = trim($m[1]);
        $msg     = trim($m[2] ?? '');
    }
    $up->execute(['Quick Callback Form', $service, $msg, $r['id']]);
}

// Old contact page rows
$hasContacts = $db->query("SELECT name FROM sqlite_master WHERE type='table' AND name='contacts'")->fetchColumn();
$moved = 0;
if ($hasContacts) {
    $ins = $db->prepare("INSERT INTO bookings (name, email, phone, msg, status, source, timestamp) VALUES (?, ?, ?, ?, 'not_converted', 'Contact Page', ?)");
    foreach ($db->query('SELECT * FROM contacts ORDER BY id')->fetchAll(PDO::FETCH_ASSOC) as $c) {
        $ins->execute([$c['name'], $c['email'], $c['phone'], $c['message'], $c['timestamp']]);
        $moved++;
    }
    $db->exec('DELETE FROM contacts');
}

$db->commit();
echo "Updated " . count($rows) . " booking rows, moved $moved contact rows.\n";
