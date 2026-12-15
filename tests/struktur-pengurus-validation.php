<?php
declare(strict_types=1);

// Run from the repository root with: php tests/struktur-pengurus-validation.php
$data = require dirname(__DIR__) . '/data/struktur-pengurus.php';
$failures = [];

$asArray = static fn ($value): array => is_array($value) ? $value : [];
$namesFromRecords = static function (array $records): array {
    $names = [];
    foreach ($records as $record) {
        $names[] = is_array($record) ? ($record['nama'] ?? null) : $record;
    }

    return $names;
};
$checkCount = static function (string $label, array $items, int $expected) use (&$failures): void {
    if (count($items) !== $expected) {
        $failures[] = "$label: expected $expected, got " . count($items);
    }
};

$exOfficio = $asArray($data['penasehat'] ?? null);
$board = $asArray($data['dewanPembina'] ?? null);
$honor = $asArray($data['dewanKehormatan'] ?? null);
$daily = $asArray($data['pimpinanHarian'] ?? null);
$fields = $asArray($data['bidang'] ?? null);
$institutions = $asArray($data['lembaga'] ?? null);

$dailyRecords = [];
foreach (['ketua', 'wakilKetua', 'sekretaris', 'bendahara'] as $group) {
    $records = $asArray($daily[$group] ?? null);
    if ($group === 'ketua') {
        $dailyRecords[] = $records;
    } else {
        $dailyRecords = array_merge($dailyRecords, $records);
    }
}

$coordinators = [];
$fieldMembers = [];
foreach ($fields as $field) {
    $field = $asArray($field);
    $coordinators[] = $field['koordinator'] ?? null;
    $fieldMembers = array_merge($fieldMembers, $asArray($field['anggota'] ?? null));
}

$institutionPeople = [];
foreach ($institutions as $institution) {
    $institution = $asArray($institution);
    $institutionPeople[] = $institution['ketua'] ?? null;
    $institutionPeople = array_merge($institutionPeople, $asArray($institution['anggota'] ?? null));
}

$checkCount('Ex-officio offices', $exOfficio, 2);
$checkCount('Board members', $board, 2);
$checkCount('Honorary members', $honor, 2);
$checkCount('Daily officers', $dailyRecords, 11);
$checkCount('Fields', $fields, 7);
$checkCount('Field coordinators', $coordinators, 7);
$checkCount('Field members', $fieldMembers, 26);
$checkCount('Institutions', $institutions, 4);
$checkCount('Institution people', $institutionPeople, 12);

$personalNames = array_merge(
    $namesFromRecords($board),
    $namesFromRecords($honor),
    $namesFromRecords($dailyRecords),
    $namesFromRecords($coordinators),
    $namesFromRecords($fieldMembers),
    $namesFromRecords($institutionPeople)
);
$allNames = array_merge($exOfficio, $personalNames);
$checkCount('People excluding ex-officio', $personalNames, 60);

foreach ($allNames as $index => $name) {
    if (!is_string($name) || trim($name) === '') {
        $failures[] = 'Empty or invalid name at position ' . ($index + 1);
    }
}

$seenNames = [];
foreach ($personalNames as $name) {
    if (!is_string($name) || trim($name) === '') {
        continue;
    }

    $normalized = strtolower((string) preg_replace('/\s+/u', ' ', trim($name)));
    if (isset($seenNames[$normalized])) {
        $failures[] = "Duplicate personal name: $name";
    } else {
        $seenNames[$normalized] = true;
    }
}

$allStrings = [];
$collectStrings = static function ($value) use (&$collectStrings, &$allStrings): void {
    if (is_string($value)) {
        $allStrings[] = $value;
    } elseif (is_array($value)) {
        foreach ($value as $item) {
            $collectStrings($item);
        }
    }
};
$collectStrings($data);

$requiredStrings = [
    '2025 - 2030',
    'Ketua PC NU Kota Tangerang',
    'Ketua PC Muslimat NU Kota Tangerang',
    'Nyai Hj. Nur Eka Fatimatuzzahroh',
    'Hj. Rini Rizqiyya Maryono, S.H',
    'Bidang Pengembangan Organisasi Dan Pengkaderan',
    'Bidang Pendidikan dan Dakwah',
    'Bidang Sosial, Seni dan Budaya',
    'Bidang Kesehatan dan Lingkungan Hidup',
    'Bidang Advokasi Hukum dan Politik',
    'Bidang Ekonomi dan Koperasi',
    'Bidang Penelitian dan Pengembangan',
    'Ningrum Mudi Pertami, SS, MM',
    'Wardah Sa\'adatul Hafazah',
    'Dewi Sintia Ningrum, S.M.',
    'Ustadzah Dafiniyatul ‘Ulum',
    'Koperasi Yasmin',
    'FORDAF',
    'LKP3A',
    'IHF',
];
foreach ($requiredStrings as $requiredString) {
    if (!in_array($requiredString, $allStrings, true)) {
        $failures[] = "Missing required string: $requiredString";
    }
}

$expectedRenderedStrings = [];
$collectRenderedStrings = static function ($value, string $key = '') use (&$collectRenderedStrings, &$expectedRenderedStrings): void {
    if (is_string($value)) {
        if ($value !== '' && $key !== 'foto' && $key !== 'periode') {
            $expectedRenderedStrings[] = $value;
        }
    } elseif (is_array($value)) {
        foreach ($value as $childKey => $childValue) {
            $collectRenderedStrings($childValue, (string) $childKey);
        }
    }
};
$collectRenderedStrings($data);
$expectedRenderedStrings = array_values(array_unique($expectedRenderedStrings));

$pageUrl = getenv('STRUKTUR_PENGURUS_URL') ?: 'http://localhost/FatayatNU/struktur-pengurus';
$pageContext = stream_context_create(['http' => ['timeout' => 10, 'ignore_errors' => true]]);
$pageHtml = @file_get_contents($pageUrl, false, $pageContext);
if ($pageHtml === false) {
    $failures[] = "Could not fetch rendered page: $pageUrl";
} else {
    $statusLine = $http_response_header[0] ?? '';
    if (!preg_match('/\s(200)\s/', $statusLine)) {
        $failures[] = "Unexpected page response: $statusLine";
    }

    preg_match_all('/<details\b[^>]*data-board-accordion[^>]*>/i', $pageHtml, $accordionTags);
    $openAccordionCount = count(array_filter(
        $accordionTags[0],
        static fn (string $tag): bool => (bool) preg_match('/\sopen(?:\s|>)/i', $tag)
    ));
    if (count($accordionTags[0]) !== 11 || $openAccordionCount !== 11) {
        $failures[] = 'All 11 field and institution accordions must be open in server-rendered HTML.';
    }

    $renderedText = html_entity_decode(strip_tags($pageHtml), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $foundStrings = 0;
    foreach ($expectedRenderedStrings as $expectedString) {
        if (strpos($renderedText, $expectedString) !== false) {
            $foundStrings++;
        } else {
            $failures[] = "Missing from rendered page: $expectedString";
        }
    }
    echo "$foundStrings/" . count($expectedRenderedStrings) . " rendered data strings found.\n";

    foreach (['TODO', 'Lorem', 'Nama', 'undefined', 'null', '[object Object]'] as $forbiddenText) {
        if (stripos($renderedText, $forbiddenText) !== false) {
            $failures[] = "Forbidden placeholder found in rendered page: $forbiddenText";
        }
    }
}

if ($failures !== []) {
    fwrite(STDERR, "FAIL: Struktur pengurus validation\n");
    foreach ($failures as $failure) {
        fwrite(STDERR, "- $failure\n");
    }
    exit(1);
}

echo "PASS: Struktur pengurus validation (2 ex-officio, 2 board, 2 honor, 11 daily officers, 7 fields / 7 coordinators / 26 field members, 4 institutions / 12 people; 60 unique personal names; required strings present).\n";
