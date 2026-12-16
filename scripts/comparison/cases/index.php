<?php

require dirname(__DIR__).'/fixtures.php';

$html = '<page backtop="5mm"><page_header>h</page_header></page><page pageset="old"></page><page pageset="old"></page>';
for ($number = 0; $number < 120; $number++) {
    $title = 'B'.$number.(($number % 20) ? '' : str_repeat('very long title ', 12));
    $html .= '<page pageset="old"><bookmark title="'.$title.'" level="'.($number % 3).'"></bookmark>b'.$number.'</page>';
}

$index = static fn (...$parameters) => static function ($pdf) use ($parameters) {
    $pdf->createIndex(...$parameters);
    $pdf->writeHTML('<page>after</page>');
};

return [
    'at-the-end' => [
        'desc' => 'index of 120 bookmarks on 3 levels, on new pages at the end of the document, with titles that are too long',
        'html' => $html,
        'after' => $index('Idx', 25, 12, false, true),
        'hash' => '360ad5b533fa51d18b4d3d5e6da486de3ca335b8',
    ],
    'on-page' => [
        'desc' => 'index written on an existing page, and on the next ones',
        'html' => $html,
        'after' => $index('Idx', 25, 12, false, true, 1),
        'hash' => '0c9f5b35e776c4ef682e379a7f32b1017d3bf2db',
    ],
    'without-page-number' => [
        'desc' => 'index without the page numbers, with another font',
        'html' => $html,
        'after' => $index('Idx', 20, 15, true, false, null, 'times'),
        'hash' => 'ac47a0f61b7964a321e488711ff340b41790f16c',
    ],
    'with-margin' => [
        'desc' => 'index on an existing page, with a top margin and its own bookmark',
        'html' => $html,
        'after' => $index('Idx', 30, 12, true, true, 2, null, '20mm'),
        'hash' => 'ff6dcac4329818ebdcd8ab6fe279ed86fef9cd2d',
    ],
    'default' => [
        'desc' => 'index with the default parameters',
        'html' => $html,
        'after' => $index(),
        'hash' => '5635af5e653ec0c8398db1c885ee16e966261dac',
    ],
    'without-bookmark' => [
        'desc' => 'index of a document without bookmark',
        'html' => '<page>a</page>',
        'after' => $index('E'),
        'hash' => '706f213fa0d1143aa52c2f166c337b41843c4c04',
    ],
];
