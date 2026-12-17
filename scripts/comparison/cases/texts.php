<?php

require dirname(__DIR__).'/fixtures.php';

return [
    'justified-with-table' => [
        'desc' => 'justified text before and after a table, then two pre tags',
        'html' => '<page><div style="text-align:justify;width:70mm">' . str_repeat('lorem ipsum dolor ', 20)
            . '<table><tr><td>x</td></tr></table>' . str_repeat('sit amet ', 20)
            . "</div><pre style=\"border:solid 1px\">a\n  b</pre><pre>c</pre></page>",
        'hash' => 'd33345752082093aa4b1c49df0558e671a66ac90',
    ],
    'alignments-and-long-words' => [
        'desc' => 'left, justified, right and centered texts, and words longer than the line (known bug: the width of a p tag is ignored)',
        'html' => "<page>$lorem$longWord $lorem<div style=\"width:40mm;text-align:justify\">$lorem $longWord x</div>"
            . "<div style=\"width:40mm;text-align:right\">$spaces</div>"
            . "<div style=\"width:40mm;text-align:center;line-height:8mm\">$accents</div><p style=\"width:30mm\">a "
            . str_repeat('b ', 80) . "</p></page>",
        'hash' => '3a27e07cba2e64756b4e1fa71a5914dd66cfd16e',
    ],
    'styles' => [
        'desc' => 'styles of the texts: text-transform, backgrounds, sup, sub, big, small, bold, italic, underline, sizes, and markers of the pages',
        'html' => "<page><span style=\"text-transform:uppercase\">$accents</span> "
            . "<span style=\"text-transform:capitalize;background:#FEE\">$accents</span>"
            . "<span style=\"text-transform:lowercase;background-image:url($logo)\">ABC DÉF</span><sup>sup $lorem</sup>"
            . "<sub style=\"background:yellow\">sub</sub> <big>big <small>small $lorem</small></big><b>b</b><i> i </i> <u>u</u>"
            . "<span style=\"font-size:30pt\">huge</span> t [[page_cu]]/[[page_nb]]</page>",
        'hash' => '6d8512dbb49059b8b67b2cc3800380c4622b0b20',
    ],
    'on-several-pages' => [
        'desc' => 'long texts on several pages, div with a hidden overflow, justified text with page numbers, footer on several lines. The page number of a text is the one of the page on which it starts',
        'html' => "<page backbottom=\"15mm\"><page_footer>" . str_repeat('foot ', 60) . "</page_footer>" . str_repeat($lorem, 14)
            . "<div style=\"overflow:hidden;height:20mm;text-align:justify\">" . str_repeat($lorem, 3)
            . "</div><p style=\"text-align:justify\">" . str_repeat("$lorem [[page_cu]] ", 9) . "</p></page>",
        'hash' => '36456c92d305ee7b97e4ca2d7e91e8013262757a',
    ],
    'in-cells' => [
        'desc' => 'long texts, long word and multiple spaces in cells, and justified text around a floating image',
        'html' => "<page><table border=\"1\"><tr><td style=\"width:40mm;text-align:justify\">$lorem</td>"
            . "<td style=\"width:20mm\">$longWord b</td><td style=\"width:60mm;text-align:center\">$spaces</td></tr></table>"
            . "<div style=\"text-align:justify;width:60mm\">" . $image('float:left;width:20mm') . "$lorem</div></page>",
        'hash' => 'e28d256bcefd84f8fdb140073637a4679d2cdbbf',
    ],
    'long-sentence' => [
        'desc' => 'sentence of 1100 words with one word per line: it has more lines than the limit, an exception is thrown',
        'html' => '<page><p style="margin-left:189mm">' . str_repeat('word ', 1100) . '</p></page>',
        'hash' => '4a5f16e9f4a95c38b493346cb66e4e5c17c6dbd5',
    ],
    'long-preformatted' => [
        'desc' => 'long lines in pre and code tags: they are not cut',
        'html' => "<page><pre>$longWord $lorem</pre><code>$lorem</code></page>",
        'hash' => '648df0e2fbaf85c6cf69e18cc07b0204947cd664',
    ],
    'narrow-paragraph-on-several-pages' => [
        'desc' => 'paragraph with the width of some words, on many pages',
        'html' => '<page><p style="margin-left:150mm">' . $words . '</p></page>',
        'hash' => '1a53b646aa33fb6250e103501393c43bfeb83c56',
    ],
    'multiple-spaces' => [
        'desc' => 'multiple spaces in narrow div, justified or not, and div with spaces only',
        'html' => '<page><div style="width:21mm">' . str_repeat(' a   bbbbbbbbb  c ', 20)
            . '</div><div style="width:30mm;text-align:justify">   ' . str_repeat('xx  yyyyyyyyyyyyyy   ', 20)
            . '</div><div style="width:15mm">' . str_repeat('     ', 60) . '</div></page>',
        'hash' => '347f7e59678b54fac4d7ff5caa7073e16debe585',
    ],
    'tags-that-end-a-line' => [
        'desc' => 'all the tags that end a line, in a text aligned on the right and in a centered paragraph (known bug: the text after a table or a nobreak tag is no longer aligned)',
        'html' => '<page><div style="text-align:right">abc <table><tr><th>t</th></tr></table> def <ul><li>x</li></ul> ghi '
            . '<nobreak>n</nobreak> j <hr> k <fieldset>f</fieldset></div><p style="text-align:center">a'
            . '<page_header>z</page_header>b</p></page>',
        'hash' => '2406253899fb5b12cde161c2b9f8d4342c8f7ce7',
    ],
    'aligned-paragraphs-on-several-pages' => [
        'desc' => 'paragraphs aligned on the right, justified and centered, with margins, on several pages',
        'html' => '<page backtop="10mm"><p style="text-align:right;margin:0 60mm">' . str_repeat($lorem, 9)
            . '</p><p style="text-align:justify">' . str_repeat($lorem, 12)
            . '</p><p style="text-align:center">' . str_repeat('aa bb cccccc ', 900) . '</p></page>',
        'hash' => 'd91fd4ef7808c6107e4dc5a53bd914422e24b8be',
    ],
    'containers-on-several-pages' => [
        'desc' => 'long texts in a list, a title, and a span with a background, on several pages',
        'html' => '<page><ul><li>' . str_repeat($lorem, 4) . '</li></ul><h1>' . str_repeat('title ', 300)
            . '</h1><span style="background:yellow">' . str_repeat('span ', 2500) . '</span></page>',
        'hash' => 'dc72ac364680525c401e7edba4d262f7f6edccbb',
    ],

];
