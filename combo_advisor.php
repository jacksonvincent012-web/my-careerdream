<?php
/**
 * Combination advisor endpoint.
 * Local, data-driven guidance — no external AI key required.
 */
header('Content-Type: application/json; charset=utf-8');
require __DIR__ . '/combo_knowledge.php';

$code = strtoupper(trim((string)($_POST['code'] ?? $_GET['code'] ?? '')));
$question = trim((string)($_POST['message'] ?? $_GET['message'] ?? ''));

$kb = comboKnowledge($code);
if (!$kb) {
    echo json_encode(['reply' => 'I could not find that combination. Please open a combination page and try again.'], JSON_UNESCAPED_UNICODE);
    exit;
}

function joinList(array $items, int $limit = 12): string
{
    $items = array_values($items);
    if (!$items) {
        return 'none listed';
    }
    $shown = array_slice($items, 0, $limit);
    $text = implode(', ', $shown);
    if (count($items) > $limit) {
        $text .= ' and ' . (count($items) - $limit) . ' more';
    }
    return $text;
}

function advisorReply(array $kb, string $question): string
{
    $q = mb_strtolower($question);
    $code = $kb['code'];
    $subjects = $kb['subjects'];
    $careers = $kb['careers'];
    $subjectLine = implode(', ', $subjects);
    $count = count($careers);

    // Strongest subjects = most linked careers
    $ranked = $kb['perSubject'];
    usort($ranked, fn($a, $b) => count($b['careers']) <=> count($a['careers']));
    $topSubjects = implode(', ', array_slice(array_map(fn($x) => $x['name'], $ranked), 0, 2));

    // Greeting
    if (preg_match('/\b(hi|hello|hey|good morning|good afternoon)\b/', $q) && mb_strlen($q) < 30) {
        return "Hello! I am your career advisor for combination **$code** ($subjectLine). I can explain the careers it opens, what each subject leads to, whether it suits you, and what to do next. What would you like to know?";
    }

    // Capability / help
    if (preg_match('/\b(what can you do|help|capabilities|how do you work)\b/', $q)) {
        return "I can advise you on:\n\n• Careers linked to **$code**\n• What each of your subjects leads to\n• Whether this combination fits your strengths\n• Your next steps, including further study\n• How to compare it with other combinations\n\nTry asking: “What careers can I pursue?” or “What should I do next?”";
    }

    // Subject-specific question
    foreach ($kb['perSubject'] as $item) {
        $needle = mb_strtolower($item['name']);
        if ($needle !== '' && mb_strpos($q, $needle) !== false) {
            $links = $item['careers'];
            if (!$links) {
                return "**{$item['name']}** is part of **$code**. The toolkit does not list direct careers for this subject alone, but it strengthens related fields and supports further study. Combined with your other subjects ($subjectLine), it still contributes to the $count career paths linked to this combination.";
            }
            sort($links, SORT_NATURAL | SORT_FLAG_CASE);
            return "**{$item['name']}** is one of your three subjects in **$code**. It links to " . count($links) . " career areas, including: **" . joinList($links, 10) . "**.\n\nTogether with your other subjects, it forms part of the $count career paths this combination can open. Careers with a full guide on this site are linked in the “All career paths” section above.";
        }
    }

    // Careers question ("further study" is handled by its own rule below)
    if (preg_match('/\b(career|careers|job|jobs|work|profession|what can i (do|become)|opportunit|path|paths)\b/', $q)
        && !preg_match('/\b(further study|university|college|degree|course|qualification)\b/', $q)) {
        if (!$count) {
            return "**$code** ($subjectLine) does not have direct career links in the toolkit data. That does not close doors — your subjects still support further study in many fields. Browse the full career guides to explore options, or ask me about a specific subject.";
        }
        return "With **$code** — $subjectLine — the toolkit links this combination to **$count career paths**, including: **" . joinList($careers, 14) . "**.\n\nThe strongest subject links here are **$topSubjects**. Open any linked career guide above to learn what the work involves, subjects needed, where to study in Kenya, and typical pay.";
    }

    // Suitability / advice
    if (preg_match('/\b(good|suit|fit|right for me|should i choose|advice|advise|recommend|choose|select|best|worth)\b/', $q)) {
        return "**$code** sits in the **{$kb['pathway']}** pathway under **{$kb['track']}**. Your subjects are $subjectLine.\n\nIt opens **$count career paths**, with the widest links from **$topSubjects**. This combination is a good fit if you enjoy these subjects and can see yourself in one of the linked careers. There is no “best” pathway — technical, creative and sporting careers all matter.\n\nMy advice: shortlist 2–3 combinations you like, talk to your teacher and parents, check that your school offers them, then read the career guides before you decide.";
    }

    // Further study / university
    if (preg_match('/\b(university|college|further study|degree|course|admission|kuccps|qualification|study)\b/', $q)) {
        return "Most careers linked to **$code** need further study after senior school — usually a university degree or a college/technical qualification. Your subjects ($subjectLine) prepare you for the relevant courses.\n\nOpen a linked career guide above to see where to study in Kenya and what entry requirements are typical. Then use the toolkit’s pathway steps to plan the right senior school subjects.";
    }

    // Next steps
    if (preg_match('/\b(next|steps|now|do next|proceed|plan|apply|prepare)\b/', $q)) {
        return "Here is a simple plan for **$code**:\n\n1. Talk to your career teacher or parent about this combination.\n2. Confirm your school actually offers **$code**.\n3. Read 2–3 linked career guides above — check the subjects and skills required.\n4. Create your career profile on this site so your teacher can support you.\n5. Print this page using the print tool in the admin dashboard for your records.\n\nSmall steps now make the choice much clearer.";
    }

    // Compare / other combinations
    if (preg_match('/\b(compare|other combinations|different|alternative|another)\b/', $q)) {
        return "**$code** is one option in the **{$kb['pathway']}** pathway. To compare it with alternatives, open **All combinations** from the menu above or the link at the top of this page — you can filter by pathway and track, and check how many careers each combination links to.\n\nAsk me about a specific subject here if you want to understand where it leads before switching.";
    }

    // Subject count / info summary
    if (preg_match('/\b(subject|subjects|information|info|details|tell me about|summary|about this)\b/', $q)) {
        return "**$code** — {$kb['pathway']} / {$kb['track']}\n\nYour three subjects: **$subjectLine**.\n\nIt links to **$count career paths**. " . joinList($careers, 8) . ".\n\nEach subject is explained in the “What each subject can lead to” section above. Ask me about any one of them for more detail.";
    }

    // Smart default: give the full picture
    return "For **$code** ($subjectLine), here is the quick picture: it is a **{$kb['pathway']}** combination under **{$kb['track']}**, linked to **$count career paths** such as **" . joinList($careers, 8) . "**.\n\nI can go deeper if you ask me about:\n• a specific subject\n• the careers it opens\n• whether it suits you\n• what to do next\n\nWhat would you like to explore?";
}

echo json_encode(['reply' => advisorReply($kb, $question)], JSON_UNESCAPED_UNICODE);
