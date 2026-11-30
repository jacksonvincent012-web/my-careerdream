<?php
/**
 * Combination advisor endpoint.
 * Rich, data-driven guidance — no external AI key required.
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

function joinList(array $items, int $limit = 10): string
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

function maxSalary(string $text): int
{
    preg_match_all('/\d[\d,]*/', $text, $m);
    $nums = array_map(fn($n) => (int)str_replace(',', '', $n), $m[0] ?? []);
    return $nums ? max($nums) : 0;
}

function findCareer(string $question, array $kb): ?array
{
    $q = mb_strtolower($question);
    $candidates = [];
    foreach ($kb['careers'] as $name) {
        $candidates[mb_strtolower(trim($name))] = true;
    }
    foreach ($kb['careerInfo'] as $key => $info) {
        $candidates[$key] = true;
    }
    $best = null;
    $bestLen = 0;
    foreach (array_keys($candidates) as $key) {
        $name = mb_strtolower(trim($key));
        if (mb_strlen($name) >= 4 && mb_strpos($q, $name) !== false && mb_strlen($name) > $bestLen) {
            $best = $kb['careerInfo'][$key] ?? ['name' => ucwords($key), 'source' => 'toolkit'];
            $bestLen = mb_strlen($name);
        }
    }
    return $best;
}

function advisorReply(array $kb, string $question): string
{
    $q = mb_strtolower($question);
    $code = $kb['code'];
    $subjects = $kb['subjects'];
    $careers = $kb['careers'];
    $subjectLine = implode(', ', $subjects);
    $count = count($careers);
    $isLinked = fn($name) => in_array(mb_strtolower($name), array_map('mb_strtolower', $careers), true);

    $ranked = $kb['perSubject'];
    usort($ranked, fn($a, $b) => count($b['careers']) <=> count($a['careers']));
    $topSubjects = implode(', ', array_slice(array_map(fn($x) => $x['name'], $ranked), 0, 2));

    // Greeting
    if (preg_match('/\b(hi|hello|hey|good morning|good afternoon)\b/', $q) && mb_strlen($q) < 30) {
        return "Hello! I am your career advisor for **$code** ($subjectLine). I have the full career guides, subject details, entry requirements, pay and demand data for this combination.\n\nAsk me about a career, a subject, your next steps, or whether this combination fits you.";
    }

    // Capabilities
    if (preg_match('/\b(what can you do|help|capabilities|how do you work|who are you)\b/', $q)) {
        return "I can advise you on:\n\n• Every career linked to **$code**, with what the job involves\n• Required school subjects, training and universities\n• Typical pay and job demand in Kenya\n• What each of your subjects involves\n• Your pathway, track and how to choose\n• Your next steps\n\nTry: “Tell me about Doctor”, “Which careers pay most?”, or “Where can I study?”";
    }

    // Specific career profile
    $career = findCareer($question, $kb);
    if ($career) {
        $name = $career['name'];
        $hasGuide = !empty($career['summary']) || !empty($career['description']);
        if (!$hasGuide) {
            $via = [];
            foreach ($kb['perSubject'] as $item) {
                if (in_array(mb_strtolower($name), array_map('mb_strtolower', $item['careers']), true)) {
                    $via[] = $item['name'];
                }
            }
            $out = "**$name** is one of the $count career paths linked to **$code**";
            if ($via) { $out .= " through " . implode(', ', $via); }
            $out .= ".\n\n";
            if ($kb['pathwayFocus']) {
                $out .= "It sits in the {$kb['pathway']} pathway. {$kb['pathwayFocus']}\n\n";
            }
            if ($kb['trackStudy']) {
                $out .= "Track focus ({$kb['track']}): {$kb['trackStudy']}\n\n";
            }
            $out .= "This career is named in the career guidance toolkit. A full guide with duties, training and pay is not on this site yet — open a linked guide above for a career that has one.";
            return $out;
        }
        $linkedText = $isLinked($name)
            ? "This career **is linked to your combination $code**."
            : "This career is covered in the site guides but is not directly linked to $code.";
        $out = "**$name**";
        if (!empty($career['summary'])) { $out .= " — {$career['summary']}"; }
        $out .= "\n\n$linkedText\n\n";
        if (!empty($career['description'])) {
            $out .= "What the work involves: {$career['description']}\n\n";
        }
        if (!empty($career['duties'])) {
            $out .= "Typical duties:\n• " . implode("\n• ", array_slice($career['duties'], 0, 5)) . "\n\n";
        }
        if (!empty($career['required_subjects'])) {
            $out .= "School subjects needed: **{$career['required_subjects']}**\n\n";
        }
        if (!empty($career['skills'])) {
            $out .= "Key skills: " . implode(', ', array_slice($career['skills'], 0, 6)) . "\n\n";
        }
        if (!empty($career['training'])) {
            $out .= "Training route:\n• " . implode("\n• ", array_slice($career['training'], 0, 4)) . "\n\n";
        }
        if (!empty($career['institutions'])) {
            $out .= "Where to study in Kenya: " . implode(', ', array_slice($career['institutions'], 0, 5)) . "\n\n";
        }
        if (!empty($career['salary_range'])) {
            $out .= "Typical pay: **{$career['salary_range']}**\n";
        }
        if (!empty($career['demand'])) {
            $out .= "Job demand: **{$career['demand']}**";
        }
        return rtrim($out);
    }

    // Highest pay
    if (preg_match('/\b(pay|salary|earn|money|income|highest paid|well paid|lucrative)\b/', $q)) {
        $withPay = [];
        foreach ($careers as $name) {
            $info = $kb['careerInfo'][mb_strtolower($name)] ?? null;
            if ($info && $info['salary_range']) {
                $withPay[] = ['name' => $name, 'v' => maxSalary($info['salary_range']), 's' => $info['salary_range']];
            }
        }
        usort($withPay, fn($a, $b) => $b['v'] <=> $a['v']);
        if (!$withPay) {
            return "I do not have salary data for the careers linked to **$code**. Open a linked career guide above — each guide includes typical pay in Kenya.";
        }
        $lines = [];
        foreach (array_slice($withPay, 0, 8) as $row) {
            $lines[] = "• **{$row['name']}** — {$row['s']}";
        }
        return "Careers linked to **$code** with the highest typical pay:\n\n" . implode("\n", $lines) . "\n\nPay depends on experience, location and employer. Ask “Tell me about [career]” for the full profile.";
    }

    // Demand
    if (preg_match('/\b(demand|jobs available|opportunities|employment|market|scarcity)\b/', $q)) {
        $rows = [];
        foreach ($careers as $name) {
            $info = $kb['careerInfo'][mb_strtolower($name)] ?? null;
            if ($info && $info['demand']) {
                $rows[] = ['name' => $name, 'd' => $info['demand']];
            }
        }
        if (!$rows) {
            return "I do not have demand data for these careers yet. Open a linked career guide above to see the job outlook.";
        }
        $high = array_values(array_filter($rows, fn($r) => stripos($r['d'], 'high') !== false));
        $shown = $high ? $high : $rows;
        $lines = [];
        foreach (array_slice($shown, 0, 10) as $r) {
            $lines[] = "• **{$r['name']}** — {$r['d']}";
        }
        return "Job demand for careers from **$code**:\n\n" . implode("\n", $lines) . "\n\nDemand shifts over time, so check current vacancies and county needs before you decide.";
    }

    // Where to study
    if (preg_match('/\b(where (can|to) (i )?study|university|universities|college|institution|admission|course)\b/', $q)) {
        $institutions = [];
        $related = [];
        foreach ($careers as $name) {
            $info = $kb['careerInfo'][mb_strtolower($name)] ?? null;
            if ($info && $info['institutions']) {
                $related[] = $name;
                foreach ($info['institutions'] as $inst) {
                    $institutions[trim($inst)] = true;
                }
            }
        }
        if (!$institutions) {
            return "I do not have institution data for these careers yet. Open a linked career guide above — each guide lists where to study in Kenya.";
        }
        $list = array_keys($institutions);
        sort($list, SORT_NATURAL | SORT_FLAG_CASE);
        return "Careers from **$code** can be studied at institutions such as:\n\n• " . implode("\n• ", array_slice($list, 0, 10)) . "\n\nThese train learners for careers including " . joinList($related, 6) . ". Entry requirements differ by course — ask “Tell me about [career]” for the exact training route.";
    }

    // Required subjects
    if (preg_match('/\b(required subjects|entry requirements|subjects needed|subjects required|need to study|qualifications)\b/', $q)) {
        $lines = [];
        $seen = [];
        foreach ($careers as $name) {
            $info = $kb['careerInfo'][mb_strtolower($name)] ?? null;
            if ($info && $info['required_subjects'] && !isset($seen[$info['required_subjects']])) {
                $seen[$info['required_subjects']] = true;
                $lines[] = "• **$name** — {$info['required_subjects']}";
            }
            if (count($lines) >= 8) {
                break;
            }
        }
        if (!$lines) {
            return "I do not have entry-subject data for these careers yet. Open a linked career guide above to see the required subjects.";
        }
        return "Typical school subjects required for careers from **$code**:\n\n" . implode("\n", $lines) . "\n\nYour combination ($subjectLine) covers many of these. Check each career guide for the exact requirements.";
    }

    // Subject-specific
    foreach ($kb['perSubject'] as $item) {
        $needle = mb_strtolower($item['name']);
        if ($needle !== '' && mb_strpos($q, $needle) !== false) {
            $links = $item['careers'];
            $out = "**{$item['name']}** is one of the three subjects in **$code**.\n\n";
            if ($item['content']) {
                $out .= "What you study: {$item['content']}.\n\n";
            } else {
                $out .= "It builds knowledge and skills used in the {$kb['track']} track.\n\n";
            }
            if ($links) {
                sort($links, SORT_NATURAL | SORT_FLAG_CASE);
                $out .= "It links to **" . count($links) . " career areas**, including: " . joinList($links, 12) . ".\n\n";
            } else {
                $out .= "The toolkit does not list direct careers for this subject alone, but it supports further study in related fields.\n\n";
            }
            $out .= "Within **$code**, it combines with {$kb['pathway']} subjects to open $count career paths. The strongest subject links here are **$topSubjects**.";
            return $out;
        }
    }

    // Pathway / track
    if (preg_match('/\b(pathway|track|what is this combination|explain this combination|structure)\b/', $q)) {
        $out = "**$code** belongs to the **{$kb['pathway']}** pathway, track **{$kb['track']}**.\n\n";
        if ($kb['pathwayFocus']) {
            $out .= "About the pathway: {$kb['pathwayFocus']}\n\n";
        }
        if ($kb['trackStudy']) {
            $out .= "About the track: {$kb['trackStudy']}\n\n";
        }
        if ($kb['pathwayCareers']) {
            $out .= "Where it leads: {$kb['pathwayCareers']}\n\n";
        }
        $out .= "Your subjects: **$subjectLine**. This combination links to **$count career paths**.";
        return $out;
    }

    // How to choose / assessment rules
    if (preg_match('/\b(how (do|should) i choose|choose a combination|selection|rules|assess|criteria|guidance|tips)\b/', $q)) {
        $out = "Here is how the toolkit recommends choosing a combination:\n\n";
        foreach (array_slice($kb['selectionRules'], 0, 5) as $r) {
            $out .= "• **{$r['rule']}** — {$r['explanation']}\n";
        }
        $out .= "\nThink about your own " . implode(', ', array_column($kb['assessment'], 'dimension')) . ". Talk to your teacher and parents before you decide.";
        return $out;
    }

    // Careers list
    if (preg_match('/\b(career|careers|job|jobs|work|profession|what can i (do|become)|opportunit|path|paths)\b/', $q)) {
        $withInfo = [];
        foreach ($careers as $name) {
            $info = $kb['careerInfo'][mb_strtolower($name)] ?? null;
            if ($info && $info['summary']) {
                $withInfo[] = $info;
            }
        }
        $out = "With **$code** — $subjectLine — the toolkit links this combination to **$count career paths**. The strongest subject links are **$topSubjects**.\n\n";
        if ($withInfo) {
            $out .= "Careers with full guides here include:\n";
            foreach (array_slice($withInfo, 0, 6) as $info) {
                $pay = $info['salary_range'] ? ' · ' . $info['salary_range'] : '';
                $out .= "• **{$info['name']}** — {$info['summary']}$pay\n";
            }
            $out .= "\nOther linked paths: " . joinList(array_slice($careers, 6), 10) . ".\n\n";
        } else {
            $out .= "Linked careers: **" . joinList($careers, 14) . "**.\n\n";
        }
        $out .= "Ask “Tell me about a career” to name one, or “Which careers pay most?” to compare.";
        return $out;
    }

    // Suitability
    if (preg_match('/\b(good|suit|fit|right for me|should i choose|advice|advise|recommend|best|worth)\b/', $q)) {
        $covered = 0;
        $checked = 0;
        foreach ($careers as $name) {
            $info = $kb['careerInfo'][mb_strtolower($name)] ?? null;
            if (!$info || !$info['required_subjects']) {
                continue;
            }
            $checked++;
            $needed = mb_strtolower($info['required_subjects']);
            $has = false;
            foreach ($subjects as $s) {
                if (mb_strpos($needed, mb_strtolower($s)) !== false) {
                    $has = true;
                    break;
                }
            }
            if ($has) {
                $covered++;
            }
        }
        $out = "**$code** sits in the **{$kb['pathway']}** pathway under **{$kb['track']}**, with subjects $subjectLine.\n\n";
        $out .= "It opens **$count career paths**, with the widest links from **$topSubjects**. ";
        if ($checked) {
            $verb = $covered === 1 ? 'needs' : 'need';
            $noun = $checked === 1 ? 'career' : 'careers';
            $out .= "Of $checked $noun with published entry requirements, $covered $verb at least one of your subjects — so this combination keeps many doors open. ";
        }
        $out .= "It suits you best if you enjoy these subjects and can picture yourself in one of the linked careers.\n\n";
        $out .= "Shortlist 2–3 combinations, talk to your teacher and parents, check your school offers them, and read the career guides before deciding. There is no “best” pathway — all careers deserve respect.";
        return $out;
    }

    // Further study
    if (preg_match('/\b(further study|degree|training|qualification)\b/', $q)) {
        return "Most careers linked to **$code** need further study after senior school — a university degree, college diploma or technical qualification. Your subjects ($subjectLine) prepare you for the relevant courses.\n\nAsk “Where can I study?” for institutions, “Required subjects” for entry requirements, or “Tell me about [career]” for the exact training route.";
    }

    // Next steps
    if (preg_match('/\b(next|steps|now|do next|proceed|plan|apply|prepare)\b/', $q)) {
        return "Here is a practical plan for **$code**:\n\n1. Talk to your career teacher or parent about this combination.\n2. Confirm your school actually offers it.\n3. Read 2–3 linked career guides — check subjects, skills and pay.\n4. Ask me “Which careers pay most?” and “Where can I study?”\n5. Create your career profile so your teacher can support you.\n6. Print this page from the admin dashboard for your records.\n\nSmall steps now make the choice much clearer.";
    }

    // Smart default
    return "For **$code** ($subjectLine): it is a **{$kb['pathway']}** combination under **{$kb['track']}**, linked to **$count career paths** including **" . joinList($careers, 8) . "**.\n\nI have full guides with duties, subjects, training, pay and demand. Ask me:\n• “Tell me about [career]”\n• “What does each subject involve?”\n• “Which careers pay most?”\n• “Where can I study?”\n• “Is it right for me?”";
}

echo json_encode(['reply' => advisorReply($kb, $question)], JSON_UNESCAPED_UNICODE);
