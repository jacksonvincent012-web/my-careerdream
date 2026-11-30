<?php
header('Content-Type: image/svg+xml; charset=utf-8');
require 'db.php';
require 'helper.php';

$slug = trim((string)($_GET['slug'] ?? ''));
$stmt = $pdo->prepare('SELECT career_name FROM careers WHERE slug = ?');
$stmt->execute([$slug]);
$name = $stmt->fetchColumn() ?: 'Career Guide';

$icons = [
    'doctor' => '<path d="M-28 -38 v26 a28 28 0 0 0 56 0 v-26"/><path d="M0 16 v18 a18 18 0 0 1 -36 0"/><circle cx="0" cy="16" r="3" fill="#1E2E8A"/>',
    'engineer' => '<circle cx="0" cy="0" r="26"/><path d="M0 -40 v10 M0 30 v10 M-40 0 h10 M30 0 h10 M-28 -28 l7 7 M21 21 l7 7 M-28 28 l7 -7 M21 -21 l7 -7"/><circle cx="0" cy="0" r="8"/>',
    'pilot' => '<path d="M-42 6 L40 -30 L14 6 L40 18 L-6 14 L-22 34 L-18 8 Z"/>',
    'nurse' => '<rect x="-10" y="-36" width="20" height="72" rx="4"/><rect x="-36" y="-10" width="72" height="20" rx="4"/>',
    'architect' => '<path d="M-28 34 V-34 H28 V34"/><path d="M-40 34 H40"/><path d="M-14 -18 h10 M4 -18 h10 M-14 0 h10 M4 0 h10 M-14 18 h10 M4 18 h10"/>',
    'ict-specialist' => '<rect x="-38" y="-32" width="76" height="50" rx="5"/><path d="M-10 18 v10 M10 18 v10 M-24 28 h48"/>',
    'scientist' => '<path d="M-14 -36 h28 M-8 -36 v20 L-30 30 a6 6 0 0 0 5 8 H25 a6 6 0 0 0 5 -8 L8 -16 v-20"/><path d="M-20 18 h40"/>',
    'teacher' => '<path d="M-34 -28 a6 6 0 0 1 6 -6 H30 a6 6 0 0 1 6 6 V32 a6 6 0 0 1 -6 6 H-28 a6 6 0 0 1 -6 -6 Z"/><path d="M-10 -34 V38"/><path d="M2 -12 h20 M2 4 h20 M2 20 h14"/>',
    'lawyer' => '<path d="M0 -38 V32 M-30 -24 H30 M-30 -24 l-14 24 h28 Z M30 -24 l-14 24 h28 Z"/><path d="M-16 36 H16"/>',
    'accountant' => '<rect x="-26" y="-38" width="52" height="76" rx="6"/><rect x="-16" y="-28" width="32" height="14" rx="2"/><path d="M-12 2 h6 M2 2 h6 M-12 16 h6 M2 16 h6 M-12 30 h6 M2 30 h6"/>',
    'journalist' => '<rect x="-10" y="-38" width="20" height="40" rx="10"/><path d="M-22 -6 a22 22 0 0 0 44 0 M0 16 v18 M-14 34 h28"/>',
    'entrepreneur' => '<path d="M-24 0 a24 24 0 1 1 48 0 c0 12 -10 18 -12 26 h-24 c-2 -8 -12 -14 -12 -26 Z"/><path d="M-10 26 h20 M-8 34 h16"/><path d="M-16 -2 l8 8 l16 -18"/>',
    'artist' => '<path d="M-34 0 a34 34 0 1 1 68 0 c0 14 -12 18 -22 14 c-8 -3 -14 2 -12 10 c2 8 -4 14 -14 12 a34 34 0 0 1 -20 -36 Z"/><circle cx="-14" cy="-14" r="3" fill="#1E2E8A"/><circle cx="2" cy="-22" r="3" fill="#1E2E8A"/><circle cx="18" cy="-8" r="3" fill="#1E2E8A"/>',
    'athlete' => '<circle cx="4" cy="-30" r="8"/><path d="M-2 -18 L14 -2 L2 10 L-14 24 M14 -2 L30 8 M2 10 L18 30"/><path d="M-24 8 L-6 0"/>',
    'musician' => '<path d="M-6 26 V-32 L28 -40 V18"/><ellipse cx="-16" cy="26" rx="12" ry="9" fill="#1E2E8A"/><ellipse cx="18" cy="18" rx="12" ry="9" fill="#1E2E8A"/>',
    'chef' => '<path d="M-26 8 a18 18 0 0 1 -4 -34 a20 20 0 0 1 38 -10 a20 20 0 0 1 38 10 a18 18 0 0 1 -4 34 Z"/><path d="M-26 8 V30 H26 V8"/><path d="M-12 30 v-12 M0 30 v-12 M12 30 v-12"/>',
    'software-engineer' => '<path d="M-18 -26 L-40 0 L-18 26 M18 -26 L40 0 L18 26"/><path d="M8 -34 L-8 34"/>',
    'data-analyst' => '<path d="M-36 30 H36"/><rect x="-30" y="4" width="14" height="26" rx="2"/><rect x="-8" y="-12" width="14" height="42" rx="2"/><rect x="14" y="-26" width="14" height="56" rx="2"/><path d="M-30 -26 L-8 -36 L14 -20 L32 -32"/>',
    'pharmacist' => '<rect x="-14" y="-32" width="28" height="64" rx="14"/><path d="M-14 0 H14"/>',
    'clinical-officer' => '<path d="M-26 -36 v24 a26 26 0 0 0 52 0 v-24"/><path d="M0 14 v18 a16 16 0 0 1 -32 0"/><circle cx="0" cy="14" r="3" fill="#1E2E8A"/><path d="M-6 30 h12 M0 24 v12" stroke-width="4"/>',
    'agricultural-officer' => '<path d="M-32 30 C-32 -14 4 -34 36 -34 C36 4 12 34 -32 30 Z"/><path d="M-32 30 L20 -18"/>',
    'electrician' => '<path d="M6 -38 L-22 6 H0 L-6 38 L26 -8 H4 Z" fill="#1E2E8A" stroke="none"/>',
    'quantity-surveyor' => '<rect x="-38" y="-14" width="76" height="28" rx="4"/><path d="M-28 -14 v10 M-16 -14 v14 M-4 -14 v10 M8 -14 v14 M20 -14 v10 M32 -14 v14"/>',
    'solar-technician' => '<circle cx="0" cy="-18" r="12"/><path d="M0 -38 v-8 M0 2 v8 M-20 -18 h-8 M20 -18 h8 M-14 -32 l-6 -6 M14 -32 l6 -6 M-14 -4 l-6 6 M14 -4 l6 6"/><rect x="-30" y="14" width="60" height="24" rx="3"/><path d="M-10 14 v24 M10 14 v24 M-30 26 h60"/>',
];

$icon = $icons[$slug] ?? '<circle cx="0" cy="0" r="28"/><path d="M-18 0 h36 M0 -18 v36"/>';

header('Cache-Control: public, max-age=86400');
?>
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 240" role="img" aria-label="<?= e($name) ?> career illustration">
    <defs>
        <linearGradient id="bg" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0" stop-color="#1E2E8A"/>
            <stop offset="1" stop-color="#0f172a"/>
        </linearGradient>
    </defs>
    <rect width="400" height="240" fill="url(#bg)"/>
    <circle cx="340" cy="30" r="110" fill="#1E2E8A" opacity="0.08"/>
    <circle cx="40" cy="220" r="80" fill="#ffffff" opacity="0.04"/>
    <g transform="translate(200 120)" fill="none" stroke="#1E2E8A" stroke-width="7" stroke-linecap="round" stroke-linejoin="round">
        <?= $icon ?>
    </g>
</svg>
