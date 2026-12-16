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
        'desc' => 'long texts on several pages, div with a hidden overflow, justified text with page numbers, footer on several lines (known bug: the page number is the one of the first page)',
        'html' => "<page backbottom=\"15mm\"><page_footer>" . str_repeat('foot ', 60) . "</page_footer>" . str_repeat($lorem,14)
            . "<div style=\"overflow:hidden;height:20mm;text-align:justify\">" . str_repeat($lorem,3)
            . "</div><div style=\"text-align:justify\">" . str_repeat("$lorem [[page_cu]] ", 9) . "</div></page>",
        'hash' => 'bc65be4eca50c3bd52a9711cfad85faedc87da0b',
    ],
    'in-cells' => [
        'desc' => 'long texts, long word and multiple spaces in cells, and justified text around a floating image',
        'html' => "<page><table border=\"1\"><tr><td style=\"width:40mm;text-align:justify\">$lorem</td>"
            . "<td style=\"width:20mm\">$longWord b</td><td style=\"width:60mm;text-align:center\">$spaces</td></tr></table>"
            . "<div style=\"text-align:justify;width:60mm\">" . $image('float:left;width:20mm') . "$lorem</div></page>",
        'hash' => 'e28d256bcefd84f8fdb140073637a4679d2cdbbf',
    ],
    'long-sentence' => [
        'desc' => 'sentence of 1100 words in a narrow div: the limit of the number of lines is not reached (known bug: the width, the border and the left margin of a block taller than a page are wrong)',
        'html' => '<page><div style="width:10mm">' . str_repeat('word ', 1100) . '</div></page>',
        'hash' => '3c4e93994138fa3973a10ed0322c4241d70e3797',
    ],
    'long-preformatted' => [
        'desc' => 'long lines in pre and code tags: they are not cut',
        'html' => "<page><pre>$longWord $lorem</pre><code>$lorem</code></page>",
        'hash' => '648df0e2fbaf85c6cf69e18cc07b0204947cd664',
    ],
    'narrow-block-on-several-pages' => [
        'desc' => 'div with the width of one word, on several pages (known bug: the width, the border and the left margin of a block taller than a page are wrong)',
        'html' => '<page><div style="width:8mm">' . $words . '</div></page>',
        'hash' => '9bd4fca8444965f234fdb9bec6115b9a7e75b78e',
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
    'blocks-on-several-pages' => [
        'desc' => 'justified and centered texts in blocks with a border and a background, on several pages (known bug: the width, the border and the left margin of a block taller than a page are wrong)',
        'html' => '<page backtop="10mm"><div style="border:solid 1px red;width:60mm;background:#EEE">' . str_repeat($lorem,9)
            . '</div><p style="text-align:justify">' . str_repeat($lorem,12)
            . '</p><div style="text-align:center;border:solid 1px">' . str_repeat("aa bb cccccc ", 900) . '</div></page>',
        'hash' => '09283c4fecab0bba6a17edd76af2cfe9ff49ad39',
    ],
    'containers-on-several-pages' => [
        'desc' => 'long texts in a list, a title, a blockquote and a span with a background, on several pages (known bug: the width, the border and the left margin of a block taller than a page are wrong)',
        'html' => '<page><ul><li>' . str_repeat($lorem,4) . '</li></ul><h1>' . str_repeat('title ', 300)
            . '</h1><blockquote style="border:solid 1px">' . str_repeat('quote ', 3000)
            . '</blockquote><span style="background:yellow">' . str_repeat('span ', 2500) . '</span></page>',
        'hash' => 'ad3f89ef4293d09be2421038c94d53ac4abaeb9b',
    ],
];
