<?php

require dirname(__DIR__).'/fixtures.php';

return [
    'thead-tfoot-col-spans' => [
        'desc' => 'table with thead, tfoot, tbody, col, colspan, rowspan and vertical alignments, centered and aligned on the right',
        'html' => '<page>'
            . '<table border="1" cellpadding="4" cellspacing="3" align="center" style="border:solid 1mm red;background:#EFE;width:80%">'
            . '<col style="width:20%" class="k"><col style="width:30%" span="2"><thead><tr><th>h1</th>'
            . '<th colspan="2">h2</th></tr></thead><tfoot><tr><td colspan="3">foot</td></tr></tfoot><tbody><tr>'
            . '<td rowspan="2" style="vertical-align:middle">r</td><td>b</td><td style="vertical-align:bottom">c</td></tr><tr>'
            . '<td colspan="2">d<br>e</td></tr></tbody></table><table align="right"><tr><td>right</td></tr></table></page>',
        'hash' => '781bc31415578538ee70e7b35519a9db76960e14',
    ],
    'border-collapse' => [
        'desc' => 'table with collapsed borders',
        'html' => '<page><table style="border-collapse:collapse;border:solid 1px red"><thead><tr><th style="border:solid 1px">h</th>'
            . '<th style="border:solid 1px">i</th></tr></thead><tr><td style="border:solid 1px">1</td>'
            . '<td style="border:solid 1px;width:30mm">2</td></tr><tr><td style="border:solid 1px">3</td>'
            . '<td style="border:solid 1px">4</td></tr></table></page>',
        'hash' => 'eb518187eb346e79a628d6dd3a3bef1653650255',
    ],
    'table-on-several-pages' => [
        'desc' => 'table with a border and a background on several pages: the header and the footer are on each page',
        'html' => '<page backtop="10mm"><table style="width:100%;border:solid 1px blue;background:#FFE"><thead><tr><th>H</th>'
            . '<th>I</th></tr></thead><tfoot><tr><td>F</td><td>G</td></tr></tfoot>' . $tableRows(70) . '</table>after</page>',
        'hash' => '3e6c857ef8cfc411ce4823b43a2e95d73bb187d2',
    ],
    'nested-tables-and-lists' => [
        'desc' => 'table in a cell, with a list, and table in a div in a cell',
        'html' => '<page>txt<table border="1"><tr><td><table border="1"><thead><tr><td>nh</td></tr></thead><tr><td><ul><li>x<ol>'
            . '<li>y</li></ol></li></ul></td></tr></table></td><td><div style="border:solid 1px red;width:30mm">d<table><tr>'
            . '<td>z</td></tr></table></div></td></tr></table></page>',
        'hash' => '40bf43c73912859c3023a067dceaa8c7ac8f4348',
    ],
    'cell-too-long' => [
        'desc' => 'cell higher than the page: an exception is thrown',
        'html' => '<page><table><tr><td>' . str_repeat('a<br>', 200) . '</td></tr></table></page>',
        'hash' => '7f26be23866a2d6a5226e5f133f61b0888cb1a14',
    ],
    'bad-number-of-columns' => [
        'desc' => 'rows with different numbers of cells',
        'html' => '<page><table><tr><td>a</td></tr><tr><td colspan="2">b</td><td>c</td></tr></table></page>',
        'hash' => '2dc23ee0286717569856037b6fe367a3fc3a370d',
    ],
    'empty-table' => [
        'desc' => 'table without row',
        'html' => '<page><table></table>x</page>',
        'hash' => 'ed96cbb64d46b5d425cb14b5f48d151f27484196',
    ],
    'without-row' => [
        'desc' => 'tables with only a header, only a footer, or both, without any other row, in the page and at its end',
        'html' => '<page>a<table border="1"><thead><tr><td>head</td></tr></thead></table>'
            . 'b<table border="1"><tfoot><tr><td>foot</td></tr></tfoot></table>'
            . 'c<table border="1"><thead><tr><td>head</td></tr></thead><tfoot><tr><td>foot</td></tr></tfoot><tbody></tbody></table>'
            . str_repeat('d<br>', 64) . '<table border="1"><thead><tr><td>head</td></tr></thead><tfoot><tr><td>foot</td></tr></tfoot></table>'
            . 'e</page>',
        'hash' => '264b0d23f87816c634697c9b180a92aaae2842c7',
    ],
    'at-the-end-of-the-page' => [
        'desc' => 'table with a header and a footer that starts at the end of a page: it goes to the next page if the first row does not fit',
        'html' => '<page>' . str_repeat('a<br>', 70) . '<table border="1" style="background:#EEE"><thead><tr><td>head</td></tr></thead>'
            . '<tfoot><tr><td>foot</td></tr></tfoot><tr><td>row 1</td></tr><tr><td>row 2</td></tr></table>after</page>'
            . '<page>' . str_repeat('a<br>', 72) . '<table border="1" style="background:#EEE"><thead><tr><td>head</td></tr></thead>'
            . '<tfoot><tr><td>foot</td></tr></tfoot><tr><td>row 1</td></tr><tr><td>row 2</td></tr></table>after</page>',
        'hash' => 'd4e72cbc52f747f3289c0871cc6ab54b5f73d70c',
    ],
    'border-collapse-on-several-pages' => [
        'desc' => 'table with collapsed borders, header and footer, on several pages',
        'html' => '<page backtop="10mm"><table style="border-collapse:collapse;width:100%"><thead><tr>'
            . '<th style="border:solid 1px;width:30%">h</th><th style="border:solid 1px">i</th></tr></thead><tfoot><tr>'
            . '<td colspan="2" style="border:solid 1px">f</td></tr></tfoot>'
            . str_repeat('<tr style="background:#EEE"><td style="border:solid 1px">1</td><td style="border:solid 1px;vertical-align:middle">2<br>3</td></tr>', 60)
            . '</table></page>',
        'hash' => '61d0b3d136992ffcc43148e1701f31de165fdbca',
    ],
    'rowspan-on-several-pages' => [
        'desc' => 'cells on 3 rows, in a table on several pages: they are not cut',
        'html' => '<page>' . str_repeat('x<br>', 45) . '<table border="1">'
            . str_repeat('<tr><td rowspan="3">r</td><td>a</td></tr><tr><td>b<br>b</td></tr><tr><td>c</td></tr>', 15)
            . '</table></page>',
        'hash' => 'b4a71d0711be324b9c5ebeac01ce1613da844af9',
    ],
    'table-in-thead' => [
        'desc' => 'table with its own header in the header of a table, on several pages',
        'html' => '<page><table border="1"><thead><tr><td><table border="1"><thead><tr><td>in</td></tr></thead><tr>'
            . '<td>x</td></tr></table></td></tr></thead>' . str_repeat('<tr><td>row<br>row</td></tr>', 50) . '</table></page>',
        'hash' => '7d3e0c230808823a9dbbc91a3617360bf1953bb0',
    ],
    'table-in-tfoot' => [
        'desc' => 'table with its own footer in the footer of a table, on several pages',
        'html' => '<page><table border="1"><tfoot><tr><td><table border="1"><tfoot><tr><td>in</td></tr></tfoot>'
            . '<tr><td>x</td></tr></table></td></tr></tfoot>' . str_repeat('<tr><td>row<br>row</td></tr>', 50) . '</table></page>',
        'hash' => '48465e423afd8df95e9b6feaa56e53d7dc9c89ec',
    ],
    'table-in-page-header' => [
        'desc' => 'table in the header of the page, above a table on several pages',
        'html' => '<page backtop="25mm" backbottom="20mm"><page_header><table style="width:100%;border:solid 1px"><tr>'
            . '<td style="width:50%">H</td><td>[[page_cu]]</td></tr></table></page_header><page_footer>'
            . '<div style="border:solid 1px red">F</div></page_footer><table border="1"><thead><tr><th>t</th></tr></thead>'
            . str_repeat('<tr><td>row<br>row</td></tr>', 60) . '</table></page>',
        'hash' => 'dcae5c28c6ed77a8fff1f7d73abbd5bce71b33b2',
    ],
    'colgroup' => [
        'desc' => 'widths and background given by the col tags of a colgroup, with colspan',
        'html' => '<page><table style="width:100mm"><colgroup><col style="width:20%"><col style="width:20mm">'
            . '<col style="width:30%;background:#FEE" class="z"></colgroup><tr><td colspan="2">a</td><td class="y">b</td></tr><tr>'
            . '<th>1</th><th colspan="2">2</th></tr></table></page>',
        'hash' => '5398de4f24dbccf79e166168be9bbf08689341e2',
    ],
    'align' => [
        'desc' => 'align attribute of a table: unknown value, and value in upper case',
        'html' => '<page><table align="middle"><tr><td>x</td></tr></table><table align="RIGHT"><tr><td>x</td></tr></table></page>',
        'hash' => '09548213b79c9f443541678f46dda00e6603dfd4',
    ],
    'col-without-width' => [
        'desc' => 'col tags without width, table with a header only, and empty row',
        'html' => '<page><table><col><col style="color:red"><col style="width:20mm"><tr><td colspan="2">a</td><td>b</td></tr></table>'
            . '<table><thead><tr><td>only head</td></tr></thead></table><table><tr></tr></table>x</page>',
        'hash' => 'd6fe3a14dcbf9c2a43acd117da827da71a5238cc',
    ],
    'cells-size' => [
        'desc' => 'cells with a fixed width and height, or with a width in percent, with paddings and borders, under a div with the same size',
        'html' => '<page>' . implode('', array_map(
            static fn ($style) => '<div style="width:50mm;height:8mm;background:#FCC;' . $style . '">div</div>'
                . '<table cellspacing="0"><tr><td style="width:50mm;height:8mm;background:#CFC;' . $style . '">td</td></tr></table>'
                . '<div style="width:60mm"><table cellspacing="0" style="width:100%"><tr><td style="width:100%;background:#CCF;' . $style
                . '">a text that is on one line only</td></tr></table></div><br>',
            ['padding:0', 'padding:5mm', 'padding:0;border:solid 1mm #900', 'padding:2mm 4mm 1mm 3mm;border:solid 1mm #900']
        )) . '<table><tr><th style="width:20mm;border:solid 1px">a</th><td style="width:20mm;border:solid 1px">b</td></tr></table></page>',
        'hash' => 'b2830edf90c9d19923921ac4277f69e803c5125c',
    ],
    'many-rows-100' => [
        'desc' => 'table with 100 rows of 4 cells, to follow the generation time',
        'html' => '<page><table border="1">' . $invoiceRows(100) . '</table></page>',
        'hash' => '3ea448e34b293248e98d2aee6f8f42e330387a1f',
        'time' => 0.220,
    ],
    'many-rows-500' => [
        'desc' => 'table with 500 rows of 4 cells, to follow the generation time',
        'html' => '<page><table border="1">' . $invoiceRows(500) . '</table></page>',
        'hash' => 'eb961f2d9de91dc1d8df9fb625f63b67826387d3',
        'time' => 1.049,
    ],
    'many-rows-1000' => [
        'desc' => 'table with 1000 rows of 4 cells, to follow the generation time',
        'html' => '<page><table border="1">' . $invoiceRows(1000) . '</table></page>',
        'hash' => '3466dafe241a983c39c157a49579483e4127b7f8',
        'time' => 2.358,
    ],
    'many-rows-5000' => [
        'desc' => 'table with 5000 rows of 4 cells, to follow the generation time',
        'html' => '<page><table border="1">' . $invoiceRows(5000) . '</table></page>',
        'hash' => '2a392ee95d93a27678b64d96897edf15112bad96',
        'time' => 13.559,
    ],
];
