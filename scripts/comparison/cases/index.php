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
    'at-the-end'          => ['html' => $html, 'after' => $index('Idx', 25, 12, false, true)],
    'on-page'             => ['html' => $html, 'after' => $index('Idx', 25, 12, false, true, 1)],
    'without-page-number' => ['html' => $html, 'after' => $index('Idx', 20, 15, true, false, null, 'times')],
    'with-margin'         => ['html' => $html, 'after' => $index('Idx', 30, 12, true, true, 2, null, '20mm')],
    'default'             => ['html' => $html, 'after' => $index()],
    'without-bookmark'    => ['html' => '<page>a</page>', 'after' => $index('E')],
];
