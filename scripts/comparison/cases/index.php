<?php

require dirname(__DIR__).'/fixtures.php';

$html = '<page backtop="5mm"><page_header>h</page_header></page><page pageset="old"></page><page pageset="old"></page>';
for ($number = 0; $number < 120; $number++) {
    $title = 'B'.$number.(($number % 20) ? '' : str_repeat('very long title ', 12));
    $html .= '<page pageset="old"><bookmark title="'.$title.'" level="'.($number % 3).'"></bookmark>b'.$number.'</page>';
}

$htmlAccents = '<page>';
for ($number = 0; $number < 6; $number++) {
    $title = str_repeat('x', $number).str_repeat('é', 200);
    $htmlAccents .= '<bookmark title="'.$title.'" level="'.($number % 3).'"></bookmark>b'.$number.'<br>';
}
$htmlAccents .= '</page>';

$index = static fn (...$parameters) => static function ($pdf) use ($parameters) {
    $pdf->createIndex(...$parameters);
    $pdf->writeHTML('<page>after</page>');
};

return [
    'at-the-end' => [
        'desc' => 'index of 120 bookmarks on 3 levels, on new pages at the end of the document, with titles that are too long',
        'html' => $html,
        'after' => $index('Idx', 25, 12, false, true),
        'hash' => '16be8a181cf36f085f9ce7029e1fe0f6dcfce2e0',
    ],
    'long-titles-with-accents' => [
        'desc' => 'index with titles that are too long, on 3 levels, cut on a letter with an accent',
        'html' => $htmlAccents,
        'after' => $index('Idx', 25, 12, false, true),
        'hash' => 'b32717fc8a5ba2431379dfb5b6186badf3d4041b',
    ],
    'titles-with-tag-characters' => [
        'desc' => 'index with < and > in the titles, written as is or as entities: no title is missing',
        'html' => '<page><bookmark title="1 > 0" level="0"></bookmark><bookmark title="a < b" level="1"></bookmark>'
            . '<bookmark title="with a <b>tag</b>" level="0"></bookmark><bookmark title="c &gt; d &lt; e" level="1"></bookmark>'
            . '<a href="https://www.example.com/?a>b" title="x > y">link</a></page>',
        'after' => $index('Idx', 25, 12, false, true),
        'hash' => '48f65079ff7588e2086be6e257b3fc8e843b847b',
    ],
    'on-page' => [
        'desc' => 'index written on an existing page, and on the next ones',
        'html' => $html,
        'after' => $index('Idx', 25, 12, false, true, 1),
        'hash' => 'ae05ebd943d4f9003c1c15b7c4249f5da7b93a32',
    ],
    'without-page-number' => [
        'desc' => 'index without the page numbers, with another font',
        'html' => $html,
        'after' => $index('Idx', 20, 15, true, false, null, 'times'),
        'hash' => '0835e0730002b15afaa3ac3e87b4fde123ab6694',
    ],
    'with-margin' => [
        'desc' => 'index on an existing page, with a top margin and its own bookmark',
        'html' => $html,
        'after' => $index('Idx', 30, 12, true, true, 2, null, '20mm'),
        'hash' => '3e312ff92eaac7edeb6e0da5fc0c70b980862084',
    ],
    'default' => [
        'desc' => 'index with the default parameters',
        'html' => $html,
        'after' => $index(),
        'hash' => '57f64feb752dfac14597a5cef13f4c905002ce1d',
    ],
    'without-bookmark' => [
        'desc' => 'index of a document without bookmark',
        'html' => '<page>a</page>',
        'after' => $index('E'),
        'hash' => '7f22347061abdf90764df54362071d5c0090f916',
    ],
];
