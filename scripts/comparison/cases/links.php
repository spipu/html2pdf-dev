<?php

require dirname(__DIR__).'/fixtures.php';

return [
    'links-and-anchors' => "<style>a{font-size:14pt}</style><page>$links<table border=\"1\"><tr><td style=\"width:60mm\">$links</td><td>$links</td></tr></table><div style=\"text-align:justify;width:70mm\">$links<a href=\"http://long\">$lorem</a></div><ul><li>$links</li></ul></page><page><a name=\"in\">target</a><a href=\"#n2\">back</a></page>",
    'link-in-page-header' => "<page backtop=\"15mm\"><page_header><a href=\"#e\">h</a><a href=\"http://h\">u</a></page_header>$lorem$lorem$lorem$lorem$lorem$lorem$lorem$lorem<a name=\"e\">e</a></page>",
    'nested-links' => '<page><a href="#x">one <a name="y">two</a> three</a> four <a name="x">x</a><a href="#x">a <a href="http://u">b</a> c</a></page>',
];
