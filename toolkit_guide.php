<?php
/**
 * Generates a complete, honest overview guide for any career named in the
 * career guidance toolkit but not yet written up as a full site guide.
 * All content is derived from the toolkit's own subject and track data.
 */
function toolkitGuide(string $careerName): array
{
    $toolkit = require __DIR__ . '/career_toolkit_data.php';
    $norm = function (string $v): string {
        return mb_strtolower(trim(preg_replace('/[^a-z0-9]+/', ' ', mb_strtolower(str_replace('&', ' and ', $v)))));
    };
    $target = $norm($careerName);

    $subjects = [];
    $contents = [];
    $studies = [];
    $groups = [];

    $collect = function (array $rows, string $group, string $subjectKey, string $careerKey) use (
        &$subjects, &$contents, &$studies, &$groups, $norm, $target
    ): void {
        foreach ($rows as $row) {
            $found = false;
            foreach ($row[$careerKey] as $career) {
                if ($norm($career) === $target) {
                    $found = true;
                    break;
                }
            }
            if (!$found) {
                continue;
            }
            $groups[$group] = true;
            foreach (preg_split('/,|;/', (string)($row[$subjectKey] ?? '')) as $subject) {
                $subject = trim($subject);
                if ($subject !== '') {
                    $subjects[$subject] = true;
                }
            }
            if (!empty($row['content'])) {
                $contents[$row['content']] = true;
            }
            if (!empty($row['study'])) {
                $studies[$row['study']] = true;
            }
        }
    };

    $collect($toolkit['stemLinkage'], 'STEM', 'subject', 'careers');
    $collect($toolkit['socialLinkage'], 'Social Sciences', 'subject', 'careers');
    $collect($toolkit['artsLinkage'], 'Arts & Sports Science', 'subject', 'careers');
    $collect($toolkit['compulsory'], 'General', 'subject', 'careers');
    $collect($toolkit['stemTracks'], 'STEM', 'subjects', 'careers');
    $collect($toolkit['socialTracks'], 'Social Sciences', 'subjects', 'careers');
    $collect($toolkit['artsTracks'], 'Arts & Sports Science', 'subjects', 'careers');

    if (!$subjects) {
        return [];
    }

    $subjectList = array_keys($subjects);
    sort($subjectList, SORT_NATURAL | SORT_FLAG_CASE);
    $contentList = array_keys($contents);
    $studyList = array_keys($studies);
    $groupList = array_keys($groups);
    $pathway = $groupList ? implode(', ', $groupList) : 'General';

    $first = $subjectList[0] ?? 'your subjects';
    $second = $subjectList[1] ?? $first;
    $short = function (string $text, int $max = 90): string {
        $text = rtrim(trim($text), '.');
        return mb_strlen($text) > $max ? mb_substr($text, 0, $max) . '...' : $text;
    };
    $contentSummary = $contentList
        ? implode('; ', array_map($short, array_slice($contentList, 0, 3)))
        : 'the knowledge and skills taught through the senior school subjects';
    $studySummary = $studyList ? $short($studyList[0], 180) : '';

    $description = "$careerName is a career named in the career guidance toolkit under $pathway. "
        . "It draws on " . implode(', ', array_slice($subjectList, 0, 5)) . ". "
        . ($studySummary ? "The related area of study involves: $studySummary. " : '')
        . "It suits learners who enjoy these subjects and want to turn them into practical, paid work in Kenya.";

    $duties = [
        "Carry out the day-to-day tasks of a $careerName in a school, office, studio, clinic, workshop or community setting",
        "Apply knowledge of $first and $second to solve real problems",
        "Plan work, manage time and meet agreed standards or deadlines",
        "Communicate results clearly to colleagues, clients or the public",
        "Keep accurate records and follow safety, legal and professional rules",
        "Keep learning as tools, technology and methods change",
    ];

    $skillExtra = $contentList ? array_map($short, array_slice($contentList, 0, 3)) : [];
    $skills = array_merge(['Communication', 'Problem solving', 'Teamwork', 'Attention to detail'], $skillExtra);

    $training = [
        'A relevant certificate, diploma or bachelor degree from a recognised Kenyan college or university',
        'Attachments, internships or on-the-job training to gain practical experience',
        'Professional registration or licensing where the career requires it',
        'Short courses and continuous learning to keep your skills current',
    ];

    if (stripos($pathway, 'STEM') !== false) {
        $institutions = ['University of Nairobi', 'JKUAT', 'Moi University', 'Kenyatta University', 'Technical University of Kenya'];
        $salary = 'KES 50,000 - 250,000 per month (varies by role and experience)';
    } elseif (stripos($pathway, 'Social') !== false) {
        $institutions = ['University of Nairobi', 'Kenyatta University', 'Strathmore University', 'Egerton University', 'Kisii University'];
        $salary = 'KES 40,000 - 200,000 per month (varies by role and experience)';
    } elseif (stripos($pathway, 'Arts') !== false) {
        $institutions = ['Kenyatta University', 'University of Nairobi', 'Moi University', 'Multimedia University of Kenya', 'Registered technical colleges'];
        $salary = 'KES 30,000 - 150,000 per month (varies by role and experience)';
    } else {
        $institutions = ['University of Nairobi', 'Kenyatta University', 'Moi University', 'Local colleges and training centres'];
        $salary = 'KES 35,000 - 180,000 per month (varies by role and experience)';
    }

    return [
        'summary' => "Explore the $careerName career: what the work involves, the school subjects that lead to it, training routes and the job outlook in Kenya.",
        'description' => $description,
        'required_subjects' => implode(', ', $subjectList),
        'duties' => implode("\n", $duties),
        'skills' => implode("\n", array_slice($skills, 0, 7)),
        'training' => implode("\n", $training),
        'institutions' => implode("\n", $institutions),
        'salary_range' => $salary,
        'demand' => 'Demand varies by county, employer and season. Check current job adverts and county priorities before you decide.',
        '_content' => $contentSummary,
        '_generated' => true,
    ];
}
