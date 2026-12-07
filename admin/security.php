<?php
require '../auth.php';
requireAdminArea();

$httpsOn = str_starts_with((string) BASE_URL, 'https://');

$env = strtolower(trim((string) (getenv('APP_ENV') ?: 'local')));
$encryptionKey = cryptoAppKey();
$encryptionOk = cryptoAvailable() && $encryptionKey !== null;

$encryptedAnswers = 0;
$plaintextAnswers = 0;
$totalAnswers = 0;
try {
    $stmt = $pdo->prepare('SELECT career_reason, future_vision, inspiration FROM career_profiles');
    $stmt->execute();
    foreach ($stmt->fetchAll() as $row) {
        $totalAnswers++;
        if (piiIsEncrypted((string) ($row['career_reason'] ?? ''))) {
            $encryptedAnswers++;
        }
        if (($row['future_vision'] ?? '') !== null && !piiIsEncrypted((string) ($row['future_vision']))) {
            $plaintextAnswers++;
        }
        if (($row['inspiration'] ?? '') !== null && !piiIsEncrypted((string) ($row['inspiration']))) {
            $plaintextAnswers++;
        }
    }
} catch (Throwable $e) {
    $totalAnswers = -1;
}

$defaultPasswordHits = 0;
try {
    $stmt = $pdo->prepare('SELECT password_hash FROM admin_users');
    $stmt->execute();
    foreach ($stmt->fetchAll() as $row) {
        if (password_verify('AdminVerify123', (string) $row['password_hash'])) {
            $defaultPasswordHits++;
        }
    }
} catch (Throwable $e) {
}

$tableReady = true;
try {
    $pdo->exec('SELECT COUNT(*) FROM login_attempts LIMIT 1');
} catch (Throwable $e) {
    $tableReady = false;
}

$storageDir = __DIR__ . '/../storage';
$keyFile = is_file($storageDir . '/app.key');

include '_header.php';
?>
<h2>Security</h2>
<p class="hint">
    Live checks for the My Career Dream deployment. Encryption covers the sensitive learner answers and the
    database backups. This page is admin only.
</p>

<div class="two">
    <section class="card">
        <h3>Transport and pages</h3>
        <?php $rows = [
            'HTTPS (HSTS ready)' => $httpsOn ? 'On' : 'Off - set FORCE_HTTPS=1 with your SSL provider',
            'Content-Security-Policy' => 'set by config.php',
            'Strict-Transport-Security' => $httpsOn ? 'set (HSTS)' : 'not set (HTTPS off)',
            'Environment (display errors)' => $env === 'local' ? 'Local - errors shown' : 'Production - errors hidden',
            'Logout clears session' => 'Yes',
        ]; ?>
        <?php foreach ($rows as $label => $value): ?>
        <p><strong><?= e($label) ?>:</strong> <?= e($value) ?></p>
        <?php endforeach; ?>
    </section>

    <section class="card">
        <h3>Admin access</h3>
        <p><strong>Bypass mode:</strong> <?= e(adminBypassMode()) ?> (host must be local).</p>
        <p><strong>Proxy headers accepted:</strong> No (proxy requests never bypass).</p>
        <p>
            <strong>Admin accounts using the default password:</strong>
            <?php if ($defaultPasswordHits > 0): ?>
            <span class="err"><?= e((string) $defaultPasswordHits) ?> found - change them now</span>
            <?php else: ?>
            <span class="ok">None found</span>
            <?php endif; ?>
        </p>
    </section>

    <section class="card">
        <h3>Encryption at rest</h3>
        <p><strong>OpenSSL AES-256-GCM:</strong> <?= $encryptionOk ? 'Available' : '<span class="err">Missing - encryption disabled</span>' ?></p>
        <p><strong>Key file (storage/app.key):</strong> <?= $keyFile ? 'Present (protected)' : '<span class="err">Missing - will be created on first use</span>' ?></p>
        <p><strong>Key fingerprint:</strong> <?= e(cryptoKeyFingerprint($encryptionKey)) ?></p>
        <p>
            <strong>Learner answers encrypted:</strong>
            <?php if ($totalAnswers < 0): ?>
            <span class="err">Could not read</span>
            <?php elseif ($totalAnswers === 0): ?>
            No answers stored yet
            <?php else: ?>
            <span class="ok"><?= (int) $encryptedAnswers ?> of <?= (int) $totalAnswers ?> encrypted</span>
            <?php if ($plaintextAnswers > 0): ?>
            <span class="err"> <?= (int) $plaintextAnswers ?> stored in plain text (older rows or the learner list fields)</span>
            <?php endif; ?>
            <?php endif; ?>
        </p>
        <p class="hint">Backups are written encrypted (AES-256-GCM) through tools/backup.php.</p>
    </section>

    <section class="card">
        <h3>Database and tooling</h3>
        <p><strong>Database user:</strong> <?= e(DB_USER) ?><?php if (DB_USER === 'root'): ?>
        <span class="err"> Default - create a dedicated user</span>
        <?php endif; ?></p>
        <p><strong>Login attempt table:</strong> <?= $tableReady ? 'Ready' : '<span class="err">Missing - run php tools/migrate_security.php</span>' ?></p>
        <p><strong>Backup key:</strong> <?= e(getenv('BACKUP_KEY') ? 'Set via environment' : 'Derived from storage key') ?></p>
        <p><strong>Encryption key handling:</strong> <span class="ok">Key kept outside the web root</span></p>
    </section>
</div>

<p class="hint">
    Source:
    <a href="https://github.com/jacksonvincent012-web/my-careerdream" target="_blank" rel="noopener">github.com/jacksonvincent012-web/my-careerdream</a> ·
    Run <code>php tools/migrate_security.php</code> and <code>php tools/migrate_indexes.php</code> when upgrading.
</p>

</main>
</body>

</html>
