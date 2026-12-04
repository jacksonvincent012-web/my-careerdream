<?php
/**
 * Lints every PHP file in the project.
 * Run: php tests/lint.php
 * Exit code 0 = all good, 1 = at least one syntax error.
 */
$root = dirname(__DIR__);
$skipDirs = ['.git', 'backups', 'uploads', 'vendor', 'node_modules'];
$bad = 0;
$checked = 0;

$it = new RecursiveIteratorIterator(
    new RecursiveCallbackFilterIterator(
        new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS),
        function ($file) use ($skipDirs) {
            return !($file->isDir() && in_array($file->getFilename(), $skipDirs, true));
        }
    )
);

foreach ($it as $file) {
    if (!$file->isFile() || $file->getExtension() !== 'php') {
        continue;
    }
    $checked++;
    $out = [];
    $code = 0;
    exec(escapeshellarg(PHP_BINARY) . ' -l ' . escapeshellarg($file->getPathname()) . ' 2>&1', $out, $code);
    if ($code !== 0) {
        $bad++;
        echo "SYNTAX ERROR: " . str_replace($root . DIRECTORY_SEPARATOR, '', $file->getPathname()) . "\n";
        echo '  ' . implode("\n  ", $out) . "\n";
    }
}

echo "PHP files checked: $checked | syntax errors: $bad\n";
exit($bad === 0 ? 0 : 1);
