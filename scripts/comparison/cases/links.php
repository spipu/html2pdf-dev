<?php

require dirname(__DIR__).'/fixtures.php';

return [
    'links-and-anchors' => [
        'desc' => 'external links, internal links and anchors, in a text, in cells, in a justified text and in a list (known bug: an anchor with a # gives a PDF with a syntax error)',
        'html' => "<style>a{font-size:14pt}</style><page>$links<table border=\"1\"><tr><td style=\"width:60mm\">$links</td>"
            . "<td>$links</td></tr></table><div style=\"text-align:justify;width:70mm\">$links"
            . "<a href=\"http://long\">$lorem</a></div><ul><li>$links</li></ul></page><page><a name=\"in\">target</a>"
            . "<a href=\"#n2\">back</a></page>",
        'hash' => 'ebbbfae6b938f8f3127ebaf2a39575eb97e02c1c',
    ],
    'link-in-page-header' => [
        'desc' => 'internal and external links in the header of each page',
        'html' => "<page backtop=\"15mm\"><page_header><a href=\"#e\">h</a>"
            . "<a href=\"http://h\">u</a></page_header>$lorem$lorem$lorem$lorem$lorem$lorem$lorem$lorem<a name=\"e\">e</a></page>",
        'hash' => '9ffa420bb388f18459876f9284afd165b6337dde',
    ],
    'nested-links' => [
        'desc' => 'links and anchors in a link',
        'html' => '<page><a href="#x">one <a name="y">two</a> three</a> four <a name="x">x</a><a href="#x">a '
            . '<a href="http://u">b</a> c</a></page>',
        'hash' => '5321270abc990d9aa6aa7090ad7a2daac5d03fe1',
    ],
];
