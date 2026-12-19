<?php

require dirname(__DIR__).'/fixtures.php';

return [
    'links-and-anchors' => [
        'desc' => 'external links, internal links and anchors, in a text, in cells, in a justified text and in a list',
        'html' => "<style>a{font-size:14pt}</style><page>$links<table border=\"1\"><tr><td style=\"width:60mm\">$links</td>"
            . "<td>$links</td></tr></table><div style=\"text-align:justify;width:70mm\">$links"
            . "<a href=\"http://long\">$lorem</a></div><ul><li>$links</li></ul></page><page><a name=\"in\">target</a>"
            . "<a href=\"#n2\">back</a></page>",
        'hash' => '5b0d9ad3d3409b7c37b3dca4cfd0791e10a590c2',
    ],
    'link-in-page-header' => [
        'desc' => 'internal and external links in the header of each page',
        'html' => "<page backtop=\"15mm\"><page_header><a href=\"#e\">h</a>"
            . "<a href=\"http://h\">u</a></page_header>$lorem$lorem$lorem$lorem$lorem$lorem$lorem$lorem<a name=\"e\">e</a></page>",
        'hash' => '6198ce01e2d19254a2bbe51ce0319c6663c256b0',
    ],
    'nested-links' => [
        'desc' => 'links and anchors in a link',
        'html' => '<page><a href="#x">one <a name="y">two</a> three</a> four <a name="x">x</a><a href="#x">a '
            . '<a href="http://u">b</a> c</a></page>',
        'hash' => 'd59c607549f8e211c0c3d65f38a1d7c9f45f3a4b',
    ],
];
