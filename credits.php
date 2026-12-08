<?php
header('Content-Type: text/html; charset=utf-8');
require 'helper.php';
require_once __DIR__ . '/analytics.php';
trackVisit();

/** Inline formatting for the credits source file. */
function creditInline(string $text): string
{
    $text = e($text);
    $text = preg_replace('/`([^`]+)`/', '<code>$1</code>', $text);
    $text = preg_replace('/\*\*([^*]+)\*\*/', '<strong>$1</strong>', $text);
    $text = preg_replace(
        '/&lt;(https?:\/\/[^\s&]+)&gt;/',
        '<a href="$1" target="_blank" rel="noopener noreferrer">$1</a>',
        $text
    );
    return $text;
}

$raw = @file_get_contents(__DIR__ . '/CREDITS.md');
$lines = $raw === false ? [] : preg_split('/\r\n|\r|\n/', $raw);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="description" content="Credits and attributions for the third-party code, fonts and images used by My Career Dream.">
    <title>Credits &amp; Attributions | My Career Dream</title>
    <?php include __DIR__ . '/_meta.php'; ?>
    <link rel="stylesheet" href="style.css?v=38">
    <link rel="stylesheet" href="home.css?v=32">
    <link rel="stylesheet" href="mobile.css?v=2">
</head>
<body class="create-page guide-page">
    <header class="top">
        <h1>MY CAREER DREAM</h1>
        <p>Credits &amp; attributions</p>
    </header>

    <main class="guide-wrap">
        <section class="guide-hero guide-hero--bold">
            <p class="guide-eyebrow">Legal</p>
            <h2>Credits &amp; Attributions</h2>
            <p class="guide-summary">
                Every third-party component used by this project is listed here so the origin of all code and
                assets is transparent.
            </p>
        </section>

        <section class="guide-section">
            <?php if (!$lines): ?>
                <p>The credits file could not be loaded.</p>
            <?php else: ?>
                <?php
                $para = [];
                $inList = false;
                $flushPara = function () use (&$para) {
                    if ($para) {
                        echo '<p>' . creditInline(implode(' ', $para)) . '</p>' . "\n";
                        $para = [];
                    }
                };
                $closeList = function () use (&$inList) {
                    if ($inList) {
                        echo '</ul>' . "\n";
                        $inList = false;
                    }
                };
                foreach ($lines as $line) {
                    $line = rtrim($line);
                    $trim = trim($line);
                    if ($trim === '') {
                        $flushPara();
                        $closeList();
                        continue;
                    }
                    if (strpos($trim, '### ') === 0) {
                        $flushPara();
                        $closeList();
                        echo '<h4>' . creditInline(substr($trim, 4)) . '</h4>' . "\n";
                        continue;
                    }
                    if (strpos($trim, '## ') === 0) {
                        $flushPara();
                        $closeList();
                        echo '<h3>' . creditInline(substr($trim, 3)) . '</h3>' . "\n";
                        continue;
                    }
                    if (strpos($trim, '# ') === 0) {
                        $flushPara();
                        $closeList();
                        echo '<h2>' . creditInline(substr($trim, 2)) . '</h2>' . "\n";
                        continue;
                    }
                    if (strpos($trim, '- ') === 0) {
                        $flushPara();
                        if (!$inList) {
                            echo '<ul>' . "\n";
                            $inList = true;
                        }
                        echo '<li>' . creditInline(substr($trim, 2)) . '</li>' . "\n";
                        continue;
                    }
                    if ($trim === '---') {
                        $flushPara();
                        $closeList();
                        echo '<hr>' . "\n";
                        continue;
                    }
                    $para[] = $trim;
                }
                $flushPara();
                $closeList();
                ?>
            <?php endif; ?>
        </section>
    </main>

    <footer class="guide-footer">My Future. My Choice. My Journey.</footer>
</body>
</html>
