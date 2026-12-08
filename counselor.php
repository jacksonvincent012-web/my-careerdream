<?php
header('Content-Type: text/html; charset=utf-8');
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require 'db.php';
require 'helper.php';

// Only visitors with a career profile (or a valid share link / staff session) may open this page.
$shareSlug = trim((string) ($_GET['s'] ?? ''));
if (!hasCareerProfileAccess($pdo, $shareSlug)) {
    header('Location: ' . BASE_URL . '/create.php');
    exit;
}

if (!isset($_SESSION['chat'])) {
    $_SESSION['chat'] = [];
}

$careers = $pdo->query('SELECT career_name, slug, pathway, summary, required_subjects, skills FROM careers')->fetchAll();
$details = require __DIR__ . '/career_details.php';

function counselorReply(string $message, array $careers): string
{
    $msg = strtolower($message);
    $matches = [];

    // Advice layer
    $advice = '';
    if (strpos($msg, 'choose') !== false || strpos($msg, 'decide') !== false || strpos($msg, 'confused') !== false || strpos($msg, 'unsure') !== false) {
        $advice = "Choosing a career is a process. Start with what you enjoy, check which subjects you are strong in, read real career guides, and talk to people already working in those fields. It is okay to explore more than one option before deciding.\n\n";
    } elseif (strpos($msg, 'subject') !== false || strpos($msg, 'subjects') !== false) {
        $advice = "Pick subjects that match the careers you are interested in. Most careers need a mix of core subjects. Use the career guides to see the required subjects for each path, and keep your options open by not dropping key subjects too early.\n\n";
    } elseif (strpos($msg, 'university') !== false || strpos($msg, 'college') !== false || strpos($msg, 'kuccps') !== false) {
        $advice = "Research programmes and entry requirements early. Compare universities and colleges, check KUCCPS placement rules, and apply for HELB or scholarships in time. Visit campuses or open days if you can.\n\n";
    } elseif (strpos($msg, 'salary') !== false || strpos($msg, 'pay') !== false || strpos($msg, 'earn') !== false || strpos($msg, 'income') !== false) {
        $advice = "Salary depends on your qualification, experience, employer, and county. Entry-level pay is usually lower, but it grows with experience and specialisation. Use the salary ranges in the career guides as a guide, not a guarantee.\n\n";
    } elseif (strpos($msg, 'job') !== false || strpos($msg, 'employment') !== false || strpos($msg, 'work') !== false) {
        $advice = "Build practical skills, do internships, and create a simple CV highlighting your strengths. Network with professionals, join student clubs, and use platforms like LinkedIn. Keep learning even after school.\n\n";
    } elseif (strpos($msg, 'skill') !== false) {
        $advice = "Skills grow with practice. Focus on a few core skills for your chosen career, take short courses, and apply them in real projects. Soft skills like communication and teamwork matter in every career.\n\n";
    } elseif (strpos($msg, 'stress') !== false || strpos($msg, 'worried') !== false || strpos($msg, 'anxious') !== false) {
        $advice = "It is normal to feel unsure. Take it one step at a time: explore a few careers, talk to a teacher or counselor, and remember that your first choice is not your final destination. Many people change paths and succeed.\n\n";
    } elseif (strpos($msg, 'hello') !== false || strpos($msg, 'hi') !== false || strpos($msg, 'hey') !== false) {
        $advice = "Hello! I am here to help you explore careers. Ask me about a career, subject, skill, or any career-related question.\n\n";
    }

    foreach ($careers as $c) {
        $name = strtolower($c['career_name']);
        $slug = $c['slug'];
        $subjects = strtolower((string)$c['required_subjects']);
        $skills = strtolower((string)$c['skills']);
        $pathway = strtolower((string)$c['pathway']);

        $score = 0;
        // Career name match
        if (strpos($msg, $name) !== false) {
            $score += 5;
        }
        // Partial name match (e.g. "doctor" matches "Doctor")
        foreach (explode(' ', $name) as $word) {
            if (strlen($word) > 3 && strpos($msg, $word) !== false) {
                $score += 3;
            }
        }
        // Subject match
        foreach (array_map('trim', explode(',', $subjects)) as $subj) {
            if ($subj !== '' && strpos($msg, strtolower($subj)) !== false) {
                $score += 2;
            }
        }
        // Skill match
        foreach (preg_split('/\r\n|\r|\n/', $skills) as $sk) {
            $sk = trim($sk);
            if ($sk !== '' && strpos($msg, strtolower($sk)) !== false) {
                $score += 2;
            }
        }
        // Pathway match
        if (strpos($msg, $pathway) !== false) {
            $score += 1;
        }

        if ($score > 0) {
            $matches[$slug] = $score;
        }
    }

    arsort($matches);
    $top = array_slice(array_keys($matches), 0, 5);

    if (!$top) {
        // Fallback: suggest based on keywords
        if (strpos($msg, 'help') !== false || strpos($msg, 'care') !== false) {
            $top = ['doctor', 'nurse', 'pharmacist', 'clinical-officer'];
        } elseif (strpos($msg, 'money') !== false || strpos($msg, 'business') !== false) {
            $top = ['accountant', 'entrepreneur', 'data-analyst', 'lawyer'];
        } elseif (strpos($msg, 'tech') !== false || strpos($msg, 'computer') !== false || strpos($msg, 'code') !== false) {
            $top = ['software-engineer', 'ict-specialist', 'data-analyst', 'engineer'];
        } elseif (strpos($msg, 'create') !== false || strpos($msg, 'art') !== false || strpos($msg, 'music') !== false) {
            $top = ['artist', 'musician', 'architect', 'journalist'];
        } elseif (strpos($msg, 'teach') !== false) {
            $top = ['teacher', 'scientist', 'lawyer'];
        } else {
            $reply = $advice . "I'm not sure about a specific career from that. Try asking about a career (e.g. 'What does a doctor do?'), a subject (e.g. 'careers needing Biology'), or a skill (e.g. 'careers needing communication'). You can also browse all careers at <a href=\"careers.php\">Career Guides</a>.";
            return $reply;
        }
    }

    $reply = $advice;
    if ($top) {
        $reply .= "Based on your question, here are some careers that may interest you:\n";
        foreach ($top as $slug) {
            foreach ($careers as $c) {
                if ($c['slug'] === $slug) {
                    $reply .= "- <a href=\"career.php?slug=" . urlencode($slug) . "\">" . htmlspecialchars($c['career_name'], ENT_QUOTES, 'UTF-8') . "</a>: " . htmlspecialchars($c['summary'], ENT_QUOTES, 'UTF-8') . "\n";
                    break;
                }
            }
        }
        $reply .= "\nClick any career to read the full guide.";
    }
    $reply .= "\n\nYou can also <a href=\"quiz.php\">take the career quiz</a> or <a href=\"compare.php\">compare careers</a>.";
    return $reply;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (csrfCheck($_POST['csrf'] ?? '')) {
        $message = trim((string)($_POST['message'] ?? ''));
        if ($message !== '') {
            $_SESSION['chat'][] = ['role' => 'user', 'text' => $message];
            $reply = counselorReply($message, $careers);
            $_SESSION['chat'][] = ['role' => 'bot', 'text' => $reply];
        }
    }
    // Redirect to avoid resubmission
    header('Location: counselor.php');
    exit;
}

if (isset($_GET['clear'])) {
    $_SESSION['chat'] = [];
    header('Location: counselor.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="description" content="AI career counselor for Kenyan learners.">
    <title>Career Counselor | My Career Dream</title>
    <link rel="stylesheet" href="style.css?v=38">
    <link rel="stylesheet" href="showcase.css?v=8">
<link rel="stylesheet" href="mobile.css?v=2">
</head>

<body class="create-page guide-page">
    <header class="top">
        <h1>MY CAREER DREAM</h1>
        <p>Career counselor</p>
    </header>

    <main class="guide-wrap">
        <section class="guide-hero guide-hero--bold">
            <p class="guide-eyebrow">Counselor</p>
            <h2>Ask me about careers.</h2>
            <p class="guide-summary">
                Type a career, subject, or skill and I will suggest matching career guides.
            </p>
        </section>

        <section class="guide-section" style="padding: 0; overflow: hidden;">
            <div style="max-height: 460px; overflow-y: auto; padding: 20px 24px; background: #f9fafb;">
                <?php if (empty($_SESSION['chat'])): ?>
                    <p style="color: #6b7280; font-style: italic;">Start the conversation by asking a question below.</p>
                <?php else: ?>
                    <?php foreach ($_SESSION['chat'] as $entry): ?>
                        <div style="margin-bottom: 16px; <?= $entry['role'] === 'user' ? 'text-align: right;' : '' ?>">
                            <div style="display: inline-block; max-width: 85%; padding: 12px 16px; border-radius: 14px; <?= $entry['role'] === 'user' ? 'background: var(--primary); color: #fff;' : 'background: #ffffff; color: #1c2430; border: 1px solid #bfdbfe;' ?>">
                                <?= $entry['role'] === 'bot' ? $entry['text'] : e($entry['text']) ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            <form method="post" action="counselor.php" style="display: flex; gap: 10px; padding: 16px 24px; background: #ffffff; border-top: 1px solid #e5e7eb;">
                <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
                <input type="text" name="message" placeholder="Ask about a career, subject, or skill..." required style="flex: 1; padding: 12px 14px; border-radius: 8px; border: 1px solid #bfdbfe; font-size: 0.95rem;">
                <button type="submit" class="guide-btn guide-btn-primary" style="border: none; cursor: pointer;">SEND</button>
            </form>
            <div style="padding: 12px 24px; background: #f9fafb; border-top: 1px solid #e5e7eb;">
                <a href="counselor.php?clear=1" style="color: var(--primary); font-weight: 700; text-decoration: none; font-size: 0.85rem;">Clear conversation</a>
            </div>
        </section>
    </main>

    <footer class="guide-footer">My Future. My Choice. My Journey.</footer>

    <script>
        const backgrounds = [
            "images/pexels-kisii-35994427.jpg",
            "images/pexels-nairobi-athletics-9142229.jpg",
            "images/pexels-nairobi-35839372.jpg",
            "images/pexels-kishumundu-9223236.jpg",
            "images/pexels-kenya-scouts-18283970.jpg"
        ];
        backgrounds.forEach(src => { const img = new Image(); img.src = src; });
        let index = 0;
        function rotateBackground() {
            document.documentElement.style.setProperty('--bg-url', `url("${backgrounds[index]}")`);
            index = (index + 1) % backgrounds.length;
        }
        rotateBackground();
        setInterval(rotateBackground, 10000);
    </script>
</body>

</html>
