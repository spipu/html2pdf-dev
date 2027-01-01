<?php

require dirname(__DIR__).'/fixtures.php';

return [
    'justified-with-table' => [
        'desc' => 'justified text before and after a table, then two pre tags',
        'html' => '<page><div style="text-align:justify;width:70mm;' . $border . '">' . str_repeat('lorem ipsum dolor ', 20)
            . '<table><tr><td>x</td></tr></table>' . str_repeat('sit amet ', 20)
            . "</div><pre style=\"border:solid 1px\">a\n  b</pre><pre>c</pre></page>",
        'hash' => '5982a147d01772c06e04f6502684e14578e7f7c1',
    ],
    'alignments-and-long-words' => [
        'desc' => 'left, justified, right and centered texts, and words longer than the line',
        'html' => "<page><hr>$lorem$longWord $lorem<div style=\"width:40mm;text-align:justify;$border\">$lorem $longWord x</div>"
            . "<div style=\"width:40mm;text-align:right;$border\">$spaces</div>"
            . "<div style=\"width:40mm;text-align:center;line-height:8mm;$border\">$accents</div><div style=\"width:30mm;$border\"><p style=\"width:30mm\">a "
            . str_repeat('b ', 80) . "</p></div></page>",
        'hash' => '173add1e25755e57ab28663e07cf2b7e615a87a9',
    ],
    'styles' => [
        'desc' => 'styles of the texts: text-transform, backgrounds, sup, sub, big, small, bold, italic, underline, sizes, and markers of the pages',
        'html' => "<page><hr><span style=\"text-transform:uppercase\">$accents</span> "
            . "<span style=\"text-transform:capitalize;background:#FEE\">$accents</span>"
            . "<span style=\"text-transform:lowercase;background-image:url($logo)\">ABC DÉF</span><sup>sup $lorem</sup>"
            . "<sub style=\"background:yellow\">sub</sub> <big>big <small>small $lorem</small></big><b>b</b><i> i </i> <u>u</u>"
            . "<span style=\"font-size:30pt\">huge</span> t [[page_cu]]/[[page_nb]]</page>",
        'hash' => '90771138f6ba95df4aed62dec0d96aa8910ff6c4',
    ],
    'on-several-pages' => [
        'desc' => 'long texts on several pages, div with a hidden overflow, justified text with page numbers, footer on several lines. The page number of a text is the one of the page on which it starts',
        'html' => "<page backtop=\"10mm\" backbottom=\"15mm\">$ruler<page_footer>" . str_repeat('foot ', 60) . "</page_footer>" . str_repeat($lorem, 14)
            . "<div style=\"overflow:hidden;height:20mm;text-align:justify;$border\">" . str_repeat($lorem, 3)
            . "</div><p style=\"text-align:justify\">" . str_repeat("$lorem [[page_cu]] ", 9) . "</p></page>",
        'hash' => '24a11786fd1c17b692be48be1a79f748f27ed549',
    ],
    'in-cells' => [
        'desc' => 'long texts, long word and multiple spaces in cells, and justified text around a floating image',
        'html' => "<page><table border=\"1\"><tr><td style=\"width:40mm;text-align:justify\">$lorem</td>"
            . "<td style=\"width:20mm\">$longWord b</td><td style=\"width:60mm;text-align:center\">$spaces</td></tr></table>"
            . "<div style=\"text-align:justify;width:60mm;$border\">" . $image('float:left;width:20mm') . "$lorem</div></page>",
        'hash' => '3215e7a10e9069367aa73b30b69da96d817b6c8e',
    ],
    'spaces-after-inline-tags' => [
        'desc' => 'lines that start with inline tags followed by spaces: no space before the text, but still one between two words',
        'html' => "<page>\n <i>\n <u>start</u></i><br>\n <i>\n <b><u>after br</u></b>\n <u>word</u></i><br> <a href=\"#\"> <u>link</u></a> text"
            . "<div>\n <b>\n <u>div</u></b></div><p>\n <b>\n <u>p</u></b></p>"
            . "<table><tr><td>\n <span>\n <u>cell</u></span></td></tr></table><ul><li> <i> <u>li</u></i></li></ul></page>",
        'hash' => '998aba4face02f518d6de308ad982d4e53c4e7c8',
    ],
    'spaces-around-inline-tags' => [
        'desc' => 'spaces before, in and after inline tags: only one is kept, underlined only if it is in the tag, and not at the end of a line',
        'html' => '<page>a <u>before</u> b <u> in </u> c<u> start</u> d <b><s>two tags</s></b> e <del>del</del> <ins>ins</ins> <a href="#">link</a><br>'
            . '<u>before br </u><br>'
            . implode('', array_map(
                static fn (string $align): string => '<div style="width:50mm;border-right:solid 1px red;text-align:' . $align . '">'
                    . 'some words <u>underlined text </u><b>longlonglong word</b> then <sub>small sub</sub> <s>struck </s>words <a href="#">the link </a>end</div>',
                ['left', 'right', 'center', 'justify']
            )) . '</page>',
        'hash' => 'b11316e88a89cf1e12debca106c0f20b1d4b3170',
    ],
    'in-cells-without-width' => [
        'desc' => 'long text in a cell without width, alone, in a div, in a div with a border, in an inline tag, and in two cells: it uses the width of the page',
        'html' => '<page><hr>' . implode('', array_map(
            static fn (string $content): string => '<table border="1"><tr><td>' . $content . '</td></tr></table><br>',
            [
                substr($lorem, 0, 400),
                '<div>' . substr($lorem, 0, 400) . '</div>',
                '<div style="border:solid 1mm red;padding:2mm">' . substr($lorem, 0, 400) . '</div>',
                '<div><b>bold</b> ' . substr($lorem, 0, 400) . '</div>text',
                '<div>some words</div>text</td><td><div>other words</div>',
            ]
        )) . '</page>',
        'hash' => '1168c35b12213f252dacf39334a8d609c5791fa8',
    ],
    'nobreak-and-bookmark-in-lines' => [
        'desc' => 'nobreak and bookmark tags in a text: the line can always be cut before a nobreak, not on a bookmark glued to a word, and the spaces around them are only one',
        'html' => '<page>' . implode('', array_map(
            static fn (string $align): string => '<div style="width:50mm;' . $border . ';text-align:' . $align . '">'
                . 'some words before aaaaaaa<nobreak>bbbbbbbbb</nobreak> then longlonglong<bookmark title="b" level="0"></bookmark>word, <bookmark title="a" level="0"></bookmark> text <nobreak> in the tag </nobreak> end</div><br>',
            ['left', 'right', 'center', 'justify']
        )) . '</page>',
        'hash' => '51428eec0c3cc2c585f46fc257c0d5ed273345d0',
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
        'html' => '<page backtop="10mm">' . $ruler . '<p style="margin-left:150mm">' . $words . '</p></page>',
        'hash' => 'd2aaebe7b42c1c39deb00e3e547ff8e640b86a2a',
    ],
    'multiple-spaces' => [
        'desc' => 'multiple spaces in narrow div, justified or not, and div with spaces only',
        'html' => '<page><div style="width:21mm;' . $border . '">' . str_repeat(' a   bbbbbbbbb  c ', 20)
            . '</div><div style="width:30mm;text-align:justify;' . $border . '">   ' . str_repeat('xx  yyyyyyyyyyyyyy   ', 20)
            . '</div><div style="width:15mm;' . $border . '">' . str_repeat('     ', 60) . '</div></page>',
        'hash' => 'a670f606a546d14ee95887dfd1f74a9e9cf84e2b',
    ],
    'tags-that-end-a-line' => [
        'desc' => 'all the tags that end a line, in a text aligned on the right and in a centered paragraph',
        'html' => '<page><div style="width:100mm;text-align:right;' . $border . '">abc <table><tr><th>t</th></tr></table> def <ul><li>x</li></ul> ghi '
            . '<nobreak>n</nobreak> j <hr> k <fieldset>f</fieldset></div><div style="width:100mm;' . $border . '"><p style="text-align:center">a b</p></div></page>',
        'hash' => '995afd8d8fa437f9a15e141b95f5d39bc3522cfe',
    ],
    'aligned-paragraphs-on-several-pages' => [
        'desc' => 'paragraphs aligned on the right, justified and centered, with margins, on several pages',
        'html' => '<page backtop="10mm">' . $ruler . '<p style="text-align:right;margin:0 60mm">' . str_repeat($lorem, 9)
            . '</p><p style="text-align:justify">' . str_repeat($lorem, 12)
            . '</p><p style="text-align:center">' . str_repeat('aa bb cccccc ', 900) . '</p></page>',
        'hash' => '793d5c81bbf51bb25d75d2bee1b39050eb1ef627',
    ],
    'containers-on-several-pages' => [
        'desc' => 'long texts in a list, a title, and a span with a background, on several pages',
        'html' => '<page backtop="10mm">' . $ruler . '<ul><li>' . str_repeat($lorem, 4) . '</li></ul><h1>' . str_repeat('title ', 300)
            . '</h1><span style="background:yellow">' . str_repeat('span ', 2500) . '</span></page>',
        'hash' => '17f3f1077303261a3e1eb8522d567e1edde0eacb',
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
        'hash' => '94fc943e5627e958b711e766bf9fe78d6d3ed1ca',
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
        )) . '<div style="width:150mm;' . $border . '"><p style="text-align:justify;font-family:dejavusans">' . substr($lorem, 0, 900) . '</p></div></page>',
        'hash' => 'd04195b98273d6da3cde7d6501baae2e504d7212',
    ],
    'added-font-without-styles' => [
        'desc' => 'font added with a file but without its bold and italic styles, used in b and i tags',
        'html' => '<style>.my{font-family:myfont}</style><page><p class="my">regular <b>bold</b> <i>italic</i> <b><i>both</i></b></p>'
            . '<p>helvetica <i class="my">italic tag with the font</i></p></page>',
        'before' => static fn ($pdf) => $pdf->addFont('myfont', '', K_PATH_FONTS . 'dejavusans.php'),
        'hash' => '05de9f1bdcb1ed0d3162f543132f24405004e8ff',
    ],
    'span-at-start' => [
        'desc' => 'document that starts with a span followed by a text, without page tag',
        'html' => '<span style="color:red">red</span> text <span>span</span> end',
        'hash' => '91e7a724b13359d406f8655ffbaaf2b69b288d8e',
    ],
    'font-weights-and-styles' => [
        'desc' => 'bold and italic written in several ways, in a normal text, then in a bold, italic, underlined and centered one: the values that are not valid are ignored',
        'html' => '<style>td{border:solid 1px #999}</style><page><table>'
            . implode(
                '',
                array_map(
                    static fn ($style) => "<tr><td style=\"width:70mm\">$style</td><td style=\"width:50mm\"><div style=\"$style\">Some text</div></td>"
                        . "<td style=\"width:50mm;font-weight:bold;font-style:italic;text-decoration:underline;text-transform:capitalize;text-align:center\"><div style=\"$style\">Some text</div></td></tr>",
                    [
                        'font-weight:bold',
                        'font-weight:Bolder',
                        'font-weight:600',
                        'font-weight:500',
                        'font-weight:normal',
                        'font-weight:inherit',
                        'font-style:Italic',
                        'font-style:oblique',
                        'font-style:normal',
                        'font-style:abc',
                        'text-align:end',
                        'text-align:inherit',
                        'text-align:start',
                        'text-decoration:Overline',
                        'text-decoration:inherit',
                        'text-decoration:none',
                        'text-transform:Uppercase',
                        'text-transform:inherit',
                        'text-transform:none',
                    ]
                )
            )
            . '</table></page>',
        'hash' => 'babf47ad23c90ba706ae94d8c2c80c24cd74508c',
    ],
    'css-selectors' => [
        'desc' => 'CSS selectors with several classes and with a direct parent, and priority of the rules: each red text says why it is red',
        'html' => '<style>td,li{border:solid 1px #999} .a.b{color:red} .outer > tr > td > b{color:red} ul > li > i{color:red}'
            . ' #id{color:red} .c{color:blue} span.d{color:red} span{color:blue} page_header b{color:red}</style>'
            . '<page backtop="10mm"><page_header><b>red: page_header b</b></page_header>'
            . '<p><span class="a b">red: two classes</span> <span class="a">blue: only one of them</span></p>'
            . '<table class="outer"><tr><td style="width:90mm"><b>red: direct child</b><table><tr><td><b>black: in a table inside</b></td></tr></table></td></tr></table>'
            . '<ul><li><i>red: direct child of the li</i></li><li><b><i>black: not a direct child</i></b></li></ul>'
            . '<p><span id="id" class="c">red: the id has priority over the class</span></p>'
            . '<p><span class="d">red: the class has priority over the tag</span></p></page>',
        'hash' => 'b860933e9be0e1f3f3f77a4e6e630e0c1090e507',
    ],
    'font-family-and-line-height' => [
        'desc' => 'names of fonts between quotes, in a list and inherited, and line heights without unit, in percent, and with a unit that is not handled',
        'html' => '<page style="font-family:times">' . implode(
            '',
            array_map(
                static fn ($style) => "<p style=\"width:80mm;$style\">$style<br>second line</p>",
                [
                    "font-family:'courier'",
                    'font-family:courier, times',
                    'font-family:inherit',
                    'font-family:',
                    'line-height:2',
                    'line-height:150%',
                    'line-height:8mm',
                    'line-height:2em',
                ]
            )
        ) . '</page>',
        'hash' => '234194ee5ad8f2cd1481e767153d3b5e52c2301e',
    ],
    'selectors-in-upper-case' => [
        'desc' => 'an id in upper case, and the first number of a list given by a CSS rule',
        'html' => '<style>#Total{color:red} .list{start:5}</style><page><p id="TOTAL">red</p><ol class="list"><li>5</li><li>6</li></ol></page>',
        'hash' => '69393884be0a624c5594ae4d812ae05f8333257d',
    ],
];
