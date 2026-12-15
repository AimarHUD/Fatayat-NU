<?php
declare(strict_types=1);

$data = require dirname(__DIR__) . '/data/struktur-pengurus.php';
$daily = $data['pimpinanHarian'];
$dailyCount = 1 + count($daily['wakilKetua']) + count($daily['sekretaris']) + count($daily['bendahara']);
$peopleCount = count($data['dewanPembina']) + count($data['dewanKehormatan']) + $dailyCount;

foreach ($data['bidang'] as $field) {
    $peopleCount += 1 + count($field['anggota']);
}
foreach ($data['lembaga'] as $institution) {
    $peopleCount += 1 + count($institution['anggota']);
}

$expectedStats = [
    'Pengurus Terdata' => $peopleCount,
    'Pimpinan Harian' => $dailyCount,
    'Bidang Kerja' => count($data['bidang']),
    'Lembaga' => count($data['lembaga']),
];
$homeUrl = getenv('FATAYAT_HOME_URL') ?: 'http://localhost/FatayatNU/index.php';
$context = stream_context_create(['http' => ['timeout' => 10, 'ignore_errors' => true]]);
$html = @file_get_contents($homeUrl, false, $context);

if ($html === false || !preg_match('/\s200\s/', $http_response_header[0] ?? '')) {
    fwrite(STDERR, "FAIL: Could not fetch homepage with HTTP 200: $homeUrl\n");
    exit(1);
}

if (!preg_match('/<section class="section stats-section".*?<\/section>/s', $html, $sectionMatch)) {
    fwrite(STDERR, "FAIL: Statistics section was not found on the homepage.\n");
    exit(1);
}

$section = $sectionMatch[0];
preg_match_all('/<article class="stat-card".*?<\/article>/s', $section, $cardMatches);

$failures = [];
foreach ($expectedStats as $label => $expectedCount) {
    $matchingCard = false;
    foreach ($cardMatches[0] as $card) {
        $text = html_entity_decode(strip_tags($card), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        if (strpos($text, $label) === false) {
            continue;
        }

        if (!preg_match('/<strong[^>]*data-count="' . preg_quote((string) $expectedCount, '/') . '"[^>]*>' . preg_quote((string) $expectedCount, '/') . '<\/strong>/s', $card)) {
            $failures[] = "$label does not show the expected count $expectedCount.";
        } else {
            $matchingCard = true;
        }
        break;
    }
    if (!$matchingCard && !array_filter($failures, static fn (string $failure): bool => str_starts_with($failure, "$label "))) {
        $failures[] = "Missing statistics card: $label.";
    }
}

if (count($cardMatches[0]) !== count($expectedStats)) {
    $failures[] = 'Expected exactly ' . count($expectedStats) . ' statistics cards, found ' . count($cardMatches[0]) . '.';
}
if (stripos($section, 'TODO') !== false || stripos($section, 'Menunggu data resmi') !== false) {
    $failures[] = 'Unverified placeholders remain in the statistics section.';
}

if ($failures !== []) {
    fwrite(STDERR, "FAIL: Homepage statistics validation\n");
    foreach ($failures as $failure) {
        fwrite(STDERR, "- $failure\n");
    }
    exit(1);
}

echo "PASS: Homepage statistics match the roster (60 pengurus, 11 pimpinan harian, 7 bidang kerja, 4 lembaga); no TODO placeholders.\n";
