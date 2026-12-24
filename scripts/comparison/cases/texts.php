<?php

require dirname(__DIR__).'/fixtures.php';

return [
    'justified-with-table' => [
        'desc' => 'justified text before and after a table, then two pre tags',
        'html' => '<page><div style="text-align:justify;width:70mm">' . str_repeat('lorem ipsum dolor ', 20)
            . '<table><tr><td>x</td></tr></table>' . str_repeat('sit amet ', 20)
            . "</div><pre style=\"border:solid 1px\">a\n  b</pre><pre>c</pre></page>",
        'hash' => '78e9871453e424926e50fc6a1d09467d39b2c7dc',
    ],
    'alignments-and-long-words' => [
        'desc' => 'left, justified, right and centered texts, and words longer than the line',
        'html' => "<page>$lorem$longWord $lorem<div style=\"width:40mm;text-align:justify\">$lorem $longWord x</div>"
            . "<div style=\"width:40mm;text-align:right\">$spaces</div>"
            . "<div style=\"width:40mm;text-align:center;line-height:8mm\">$accents</div><p style=\"width:30mm\">a "
            . str_repeat('b ', 80) . "</p></page>",
        'hash' => 'eacd4e862a8706fc2003c100fcd1b4457b22c4e8',
    ],
    'styles' => [
        'desc' => 'styles of the texts: text-transform, backgrounds, sup, sub, big, small, bold, italic, underline, sizes, and markers of the pages',
        'html' => "<page><span style=\"text-transform:uppercase\">$accents</span> "
            . "<span style=\"text-transform:capitalize;background:#FEE\">$accents</span>"
            . "<span style=\"text-transform:lowercase;background-image:url($logo)\">ABC DÉF</span><sup>sup $lorem</sup>"
            . "<sub style=\"background:yellow\">sub</sub> <big>big <small>small $lorem</small></big><b>b</b><i> i </i> <u>u</u>"
            . "<span style=\"font-size:30pt\">huge</span> t [[page_cu]]/[[page_nb]]</page>",
        'hash' => 'fae13f54aaa85228f15c6284cc3a3f2c01d7061e',
    ],
    'on-several-pages' => [
        'desc' => 'long texts on several pages, div with a hidden overflow, justified text with page numbers, footer on several lines. The page number of a text is the one of the page on which it starts',
        'html' => "<page backbottom=\"15mm\"><page_footer>" . str_repeat('foot ', 60) . "</page_footer>" . str_repeat($lorem, 14)
            . "<div style=\"overflow:hidden;height:20mm;text-align:justify\">" . str_repeat($lorem, 3)
            . "</div><p style=\"text-align:justify\">" . str_repeat("$lorem [[page_cu]] ", 9) . "</p></page>",
        'hash' => 'ed1582be0626b5cff19580d6ec3e0b0d7f9576e4',
    ],
    'in-cells' => [
        'desc' => 'long texts, long word and multiple spaces in cells, and justified text around a floating image',
        'html' => "<page><table border=\"1\"><tr><td style=\"width:40mm;text-align:justify\">$lorem</td>"
            . "<td style=\"width:20mm\">$longWord b</td><td style=\"width:60mm;text-align:center\">$spaces</td></tr></table>"
            . "<div style=\"text-align:justify;width:60mm\">" . $image('float:left;width:20mm') . "$lorem</div></page>",
        'hash' => '48ebf1f33733ad6096c48602e05c5f3fd121bc42',
    ],
    'long-sentence' => [
        'desc' => 'sentence of 1100 words with one word per line: it has more lines than the limit, an exception is thrown',
        'html' => '<page><p style="margin-left:189mm">' . str_repeat('word ', 1100) . '</p></page>',
        'hash' => '4a5f16e9f4a95c38b493346cb66e4e5c17c6dbd5',
    ],
    'long-preformatted' => [
        'desc' => 'long lines in pre and code tags: they are not cut',
        'html' => "<page><pre>$longWord $lorem</pre><code>$lorem</code></page>",
        'hash' => '3e0955e42a8fabd9a151fd09e2b1e1fe32840bbf',
    ],
    'narrow-paragraph-on-several-pages' => [
        'desc' => 'paragraph with the width of some words, on many pages',
        'html' => '<page><p style="margin-left:150mm">' . $words . '</p></page>',
        'hash' => '489773b07fa6b8a9fe2953af4e00d98d48cc0e5e',
    ],
    'multiple-spaces' => [
        'desc' => 'multiple spaces in narrow div, justified or not, and div with spaces only',
        'html' => '<page><div style="width:21mm">' . str_repeat(' a   bbbbbbbbb  c ', 20)
            . '</div><div style="width:30mm;text-align:justify">   ' . str_repeat('xx  yyyyyyyyyyyyyy   ', 20)
            . '</div><div style="width:15mm">' . str_repeat('     ', 60) . '</div></page>',
        'hash' => 'f060bf8ec225581fffc148191ac8760b3e864093',
    ],
    'tags-that-end-a-line' => [
        'desc' => 'all the tags that end a line, in a text aligned on the right and in a centered paragraph',
        'html' => '<page><div style="text-align:right">abc <table><tr><th>t</th></tr></table> def <ul><li>x</li></ul> ghi '
            . '<nobreak>n</nobreak> j <hr> k <fieldset>f</fieldset></div><p style="text-align:center">a b</p></page>',
        'hash' => '8a67898d356d09251ac829a22cd1f120476bdaee',
    ],
    'aligned-paragraphs-on-several-pages' => [
        'desc' => 'paragraphs aligned on the right, justified and centered, with margins, on several pages',
        'html' => '<page backtop="10mm"><p style="text-align:right;margin:0 60mm">' . str_repeat($lorem, 9)
            . '</p><p style="text-align:justify">' . str_repeat($lorem, 12)
            . '</p><p style="text-align:center">' . str_repeat('aa bb cccccc ', 900) . '</p></page>',
        'hash' => '953cea27cb9ac9273027c5de293a6a2c1a598b52',
    ],
    'containers-on-several-pages' => [
        'desc' => 'long texts in a list, a title, and a span with a background, on several pages',
        'html' => '<page><ul><li>' . str_repeat($lorem, 4) . '</li></ul><h1>' . str_repeat('title ', 300)
            . '</h1><span style="background:yellow">' . str_repeat('span ', 2500) . '</span></page>',
        'hash' => 'e51560316e537b1428ba927aad21dfd6e5546e9a',
    ],
    'lines-cut-next-to-inline-tags' => [
        'desc' => 'lines cut just before and just after each inline tag, in justified, right and centered texts, and with non breaking spaces',
        'html' => '<page style="font-size:8pt">' . implode('', array_map(
            static fn ($align) => '<div style="text-align:' . $align . ';width:60mm;border-right:solid 1px #F00">' . implode('', array_map(
                static fn ($tag) => 'some words to write on the first line <' . $tag . '>' . strtok($tag, ' ') . ' longlonglong word</' . strtok($tag, ' ')
                    . '> and the end of the text<br>',
                ['a href="#a"', 'b', 'big', 'code', 'del', 'i', 'small', 'span', 'sub', 'sup', 'u']
            )) . 'some&nbsp;words to write on&nbsp;the first line with non&nbsp;breaking&nbsp;spaces</div>',
            ['justify', 'right', 'center']
        )) . '</page>',
        'hash' => '05bdd20f633cca1053c3053c2d660231b42388f9',
    ],
    'justified-unicode-fonts' => [
        'desc' => 'justified texts with Unicode fonts, with inline tags, links, underlined texts, non breaking spaces and an image, and a paragraph',
        'html' => '<page>' . implode('', array_map(
            static fn ($font) => '<div style="text-align:justify;width:90mm;border-right:solid 1px #F00;font-family:' . $font . '">'
                . $font . ': some words with accents, <b>été à la mer</b> and <u>an underlined text that is cut at the end of the line</u>, then '
                . '<a href="https://www.html2pdf.fr">a long link that is cut at the end of the line too</a>, '
                . '<del>a deleted text that is long enough</del>, some&nbsp;non&nbsp;breaking&nbsp;spaces, and ' . $image('width:10mm')
                . ' an image in the text before the end</div><br>',
            ['helvetica', 'dejavusans', 'freesans', 'dejavuserif']
        )) . '<p style="text-align:justify;font-family:dejavusans">' . substr($lorem, 0, 900) . '</p></page>',
        'hash' => 'b059b788a1dbd026408c80b487531b5c20ec67bf',
    ],
    'added-font-without-styles' => [
        'desc' => 'font added with a file but without its bold and italic styles, used in b and i tags',
        'html' => '<style>.my{font-family:myfont}</style><page><p class="my">regular <b>bold</b> <i>italic</i> <b><i>both</i></b></p>'
            . '<p>helvetica <i class="my">italic tag with the font</i></p></page>',
        'before' => static fn ($pdf) => $pdf->addFont('myfont', '', K_PATH_FONTS . 'dejavusans.php'),
        'hash' => '6a495078b230a2276de0dd3212809790262690b0',
    ],
    'span-at-start' => [
        'desc' => 'document that starts with a span followed by a text, without page tag',
        'html' => '<span style="color:red">red</span> text <span>span</span> end',
        'hash' => '5427b9c9a5cde82d60129bc4179eb758a3b1778e',
    ],
];
