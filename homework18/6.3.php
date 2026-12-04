<?php
// Catalog parser
function fetchHtml(string $url): ?string {
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_TIMEOUT => 15,
        CURLOPT_USERAGENT => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'
    ]);
    $html = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($html === false || $httpCode >= 400) {
        return null;
    }
    return $html;
}

function parseMovies(string $html): array {
    $dom = new DOMDocument();
    libxml_use_internal_errors(true);
    $dom->loadHTML('<?xml encoding="utf-8" ?>' . $html);
    libxml_clear_errors();

    $xpath = new DOMXPath($dom);
    $items = [];

    // Замените XPath-выражение на актуальное для выбранного сайта
    $cards = $xpath->query("//div[contains(@class, 'session-card')]");

    foreach ($cards as $card) {
        $title = trim($xpath->evaluate("string(.//h2[contains(@class, 'movie-title')])", $card));
        $cinema = trim($xpath->evaluate("string(.//span[contains(@class, 'cinema')])", $card));
        $hall = trim($xpath->evaluate("string(.//span[contains(@class, 'hall')])", $card));
        $datetime = trim($xpath->evaluate("string(.//time)", $card));
        $link = trim($xpath->evaluate("string(.//a[contains(@class, 'movie-link')]/@href)", $card));

        if ($title !== '') {
            $items[] = [
                'title' => $title,
                'cinema' => $cinema !== '' ? $cinema : 'Не указан',
                'hall' => $hall !== '' ? $hall : 'Не указан',
                'datetime' => $datetime !== '' ? $datetime : 'Не указано',
                'link' => $link,
            ];
        }
    }

    return $items;
}
$sourceUrl = 'https://example.com/movies';
$html = fetchHtml($sourceUrl);
$movies = $html ? parseMovies($html) : [];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Афиша сеансов</title>
</head>
<body>
    <h1>Расписание фильмов</h1>

    <?php if (empty($movies)): ?>
        <p>Не удалось получить данные или список пуст.</p>
    <?php else: ?>
        <table border="1" cellpadding="8" cellspacing="0">
            <thead>
                <tr>
                    <th>Фильм</th>
                    <th>Кинотеатр</th>
                    <th>Зал</th>
                    <th>Дата и время</th>
                    <?php if (!empty($movies[0]['extra'])): ?>
                        <th>Дополнительно</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($movies as $movie): ?>
                    <tr>
                        <td><?= htmlspecialchars($movie['title']) ?></td>
                        <td><?= htmlspecialchars($movie['cinema']) ?></td>
                        <td><?= htmlspecialchars($movie['hall']) ?></td>
                        <td><?= htmlspecialchars($movie['datetime']) ?></td>
                        <?php if (isset($movie['extra'])): ?>
                            <td><?= htmlspecialchars($movie['extra']) ?></td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>
?>