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
        'hash' => 'f771894fd0d3ac55fc8d721a220395608ea99049',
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
        'hash' => '42f7cf5f3a3d6d162f10892def176c3088a6c4c4',
    ],
    'without-page-number' => [
        'desc' => 'index without the page numbers, with another font',
        'html' => $html,
        'after' => $index('Idx', 20, 15, true, false, null, 'times'),
        'hash' => 'a3aaa60e18981489e2bd4729baf2e61d23d1858f',
    ],
    'with-margin' => [
        'desc' => 'index on an existing page, with a top margin and its own bookmark',
        'html' => $html,
        'after' => $index('Idx', 30, 12, true, true, 2, null, '20mm'),
        'hash' => '8d67a070370ba70a92c2d3d594acd36b98536bff',
    ],
    'default' => [
        'desc' => 'index with the default parameters',
        'html' => $html,
        'after' => $index(),
        'hash' => '01288b515b0d1fc05704fc7494734d4d56e1f806',
    ],
    'without-bookmark' => [
        'desc' => 'index of a document without bookmark',
        'html' => '<page>a</page>',
        'after' => $index('E'),
        'hash' => '7f22347061abdf90764df54362071d5c0090f916',
    ],
];
