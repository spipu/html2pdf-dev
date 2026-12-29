<?php

require dirname(__DIR__).'/fixtures.php';

return [
    'links-and-anchors' => [
        'desc' => 'external links, internal links and anchors, in a text, in cells, in a justified text and in a list',
        'html' => "<style>a{font-size:14pt}</style><page>$links<table border=\"1\"><tr><td style=\"width:60mm\">$links</td>"
            . "<td>$links</td></tr></table><div style=\"text-align:justify;width:70mm;$border\">$links"
            . "<a href=\"http://long\">$lorem</a></div><ul><li>$links</li></ul></page><page><a name=\"in\">target</a>"
            . "<a href=\"#n2\">back</a></page>",
        'hash' => 'cc31a8d0ec6d632b490969fe19f9a609a13904dd',
    ],
    'link-in-page-header' => [
        'desc' => 'internal and external links in the header of each page',
        'html' => "<page backtop=\"15mm\"><page_header><a href=\"#e\">h</a>"
            . "<a href=\"http://h\">u</a><hr></page_header>$lorem$lorem$lorem$lorem$lorem$lorem$lorem$lorem<a name=\"e\">e</a></page>",
        'hash' => '8a8d15a079c1135393386405993549bcfd54b3d2',
    ],
    'nested-links' => [
        'desc' => 'links and anchors in a link',
        'html' => '<page><a href="#x">one <a name="y">two</a> three</a> four <a name="x">x</a><a href="#x">a '
            . '<a href="http://u">b</a> c</a></page>',
        'hash' => '31d5e81fc85edf29ad74f5b2bd8c54c9d0783a29',
    ],
];
