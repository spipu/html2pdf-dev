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
        'hash' => '6998dc4000af82dda62c9442b417d7519eba2a34',
    ],
    'border-collapse' => [
        'desc' => 'table with collapsed borders',
        'html' => '<page><table style="border-collapse:collapse;border:solid 1px red"><thead><tr><th style="border:solid 1px">h</th>'
            . '<th style="border:solid 1px">i</th></tr></thead><tr><td style="border:solid 1px">1</td>'
            . '<td style="border:solid 1px;width:30mm">2</td></tr><tr><td style="border:solid 1px">3</td>'
            . '<td style="border:solid 1px">4</td></tr></table></page>',
        'hash' => 'ce70cba67f2be529bf2f9e1feb22af0af42afa82',
    ],
    'table-on-several-pages' => [
        'desc' => 'table with a border and a background on several pages: the header and the footer are on each page',
        'html' => '<page backtop="10mm"><table style="width:100%;border:solid 1px blue;background:#FFE"><thead><tr><th>H</th>'
            . '<th>I</th></tr></thead><tfoot><tr><td>F</td><td>G</td></tr></tfoot>' . $tableRows(70) . '</table>after</page>',
        'hash' => 'de309a0d4c535cac5e10b2e7e774fd1d05c8928e',
    ],
    'nested-tables-and-lists' => [
        'desc' => 'table in a cell, with a list, and table in a div in a cell',
        'html' => '<page>txt<table border="1"><tr><td><table border="1"><thead><tr><td>nh</td></tr></thead><tr><td><ul><li>x<ol>'
            . '<li>y</li></ol></li></ul></td></tr></table></td><td><div style="border:solid 1px red;width:30mm">d<table><tr>'
            . '<td>z</td></tr></table></div></td></tr></table></page>',
        'hash' => '4111f7b2457df9bad305878e8523cf9da2f90499',
    ],
    'cell-too-long' => [
        'desc' => 'cell higher than the page: an exception is thrown',
        'html' => '<page><table><tr><td>' . str_repeat('a<br>', 200) . '</td></tr></table></page>',
        'hash' => '7f26be23866a2d6a5226e5f133f61b0888cb1a14',
    ],
    'bad-number-of-columns' => [
        'desc' => 'rows with different numbers of cells',
        'html' => '<page><table><tr><td>a</td></tr><tr><td colspan="2">b</td><td>c</td></tr></table></page>',
        'hash' => '01efc320bd0bbc737aa03781937a5a19395b4922',
    ],
    'empty-table' => [
        'desc' => 'table without row',
        'html' => '<page><table></table>x</page>',
        'hash' => '8f7f91ea5b9ab4caf968f1b8cc79b5e0b62e9b07',
    ],
    'without-row' => [
        'desc' => 'tables with only a header, only a footer, or both, without any other row, in the page and at its end',
        'html' => '<page>a<table border="1"><thead><tr><td>head</td></tr></thead></table>'
            . 'b<table border="1"><tfoot><tr><td>foot</td></tr></tfoot></table>'
            . 'c<table border="1"><thead><tr><td>head</td></tr></thead><tfoot><tr><td>foot</td></tr></tfoot><tbody></tbody></table>'
            . str_repeat('d<br>', 64) . '<table border="1"><thead><tr><td>head</td></tr></thead><tfoot><tr><td>foot</td></tr></tfoot></table>'
            . 'e</page>',
        'hash' => '8e4c825f817b5f8c90e60bc05fee52865f55c40f',
    ],
    'at-the-end-of-the-page' => [
        'desc' => 'table with a header and a footer that starts at the end of a page: it goes to the next page if the first row does not fit',
        'html' => '<page>' . str_repeat('a<br>', 70) . '<table border="1" style="background:#EEE"><thead><tr><td>head</td></tr></thead>'
            . '<tfoot><tr><td>foot</td></tr></tfoot><tr><td>row 1</td></tr><tr><td>row 2</td></tr></table>after</page>'
            . '<page>' . str_repeat('a<br>', 72) . '<table border="1" style="background:#EEE"><thead><tr><td>head</td></tr></thead>'
            . '<tfoot><tr><td>foot</td></tr></tfoot><tr><td>row 1</td></tr><tr><td>row 2</td></tr></table>after</page>',
        'hash' => '284b889c9ccf9d926f6fb89aa340b848e5870282',
    ],
    'border-collapse-on-several-pages' => [
        'desc' => 'table with collapsed borders, header and footer, on several pages',
        'html' => '<page backtop="10mm"><table style="border-collapse:collapse;width:100%"><thead><tr>'
            . '<th style="border:solid 1px;width:30%">h</th><th style="border:solid 1px">i</th></tr></thead><tfoot><tr>'
            . '<td colspan="2" style="border:solid 1px">f</td></tr></tfoot>'
            . str_repeat('<tr style="background:#EEE"><td style="border:solid 1px">1</td><td style="border:solid 1px;vertical-align:middle">2<br>3</td></tr>', 60)
            . '</table></page>',
        'hash' => 'f6ddd3c989154d536c07e4407b59f8917ee9ab04',
    ],
    'rowspan-on-several-pages' => [
        'desc' => 'cells on 3 rows, in a table on several pages: they are not cut',
        'html' => '<page>' . str_repeat('x<br>', 45) . '<table border="1">'
            . str_repeat('<tr><td rowspan="3">r</td><td>a</td></tr><tr><td>b<br>b</td></tr><tr><td>c</td></tr>', 15)
            . '</table></page>',
        'hash' => '632e3b4168c4607b3b43a853975c3471006f7a5b',
    ],
    'table-in-thead' => [
        'desc' => 'table with its own header in the header of a table, on several pages',
        'html' => '<page><table border="1"><thead><tr><td><table border="1"><thead><tr><td>in</td></tr></thead><tr>'
            . '<td>x</td></tr></table></td></tr></thead>' . str_repeat('<tr><td>row<br>row</td></tr>', 50) . '</table></page>',
        'hash' => '851df2af30e4bb36db35892ffe5b29ba0101ef42',
    ],
    'table-in-tfoot' => [
        'desc' => 'table with its own footer in the footer of a table, on several pages',
        'html' => '<page><table border="1"><tfoot><tr><td><table border="1"><tfoot><tr><td>in</td></tr></tfoot>'
            . '<tr><td>x</td></tr></table></td></tr></tfoot>' . str_repeat('<tr><td>row<br>row</td></tr>', 50) . '</table></page>',
        'hash' => '29ae068ba130b49799c59efa2b556ed15ccb9c62',
    ],
    'table-in-page-header' => [
        'desc' => 'table in the header of the page, above a table on several pages',
        'html' => '<page backtop="25mm" backbottom="20mm"><page_header><table style="width:100%;border:solid 1px"><tr>'
            . '<td style="width:50%">H</td><td>[[page_cu]]</td></tr></table></page_header><page_footer>'
            . '<div style="border:solid 1px red">F</div></page_footer><table border="1"><thead><tr><th>t</th></tr></thead>'
            . str_repeat('<tr><td>row<br>row</td></tr>', 60) . '</table></page>',
        'hash' => '01cba5fb5abeae11fe77ad54be0c6e1aebdcf4b7',
    ],
    'colgroup' => [
        'desc' => 'widths and background given by the col tags of a colgroup, with colspan',
        'html' => '<page><table style="width:100mm"><colgroup><col style="width:20%"><col style="width:20mm">'
            . '<col style="width:30%;background:#FEE" class="z"></colgroup><tr><td colspan="2">a</td><td class="y">b</td></tr><tr>'
            . '<th>1</th><th colspan="2">2</th></tr></table></page>',
        'hash' => 'def05561938eb60309e5040e29423395d12143c2',
    ],
    'align' => [
        'desc' => 'align attribute of a table: unknown value, and value in upper case',
        'html' => '<page><table align="middle"><tr><td>x</td></tr></table><table align="RIGHT"><tr><td>x</td></tr></table></page>',
        'hash' => 'a2af7e57159c394f18be7f6c1ae9dc7e6687664a',
    ],
    'col-without-width' => [
        'desc' => 'col tags without width, table with a header only, and empty row',
        'html' => '<page><table><col><col style="color:red"><col style="width:20mm"><tr><td colspan="2">a</td><td>b</td></tr></table>'
            . '<table><thead><tr><td>only head</td></tr></thead></table><table><tr></tr></table>x</page>',
        'hash' => '0b691f221be5ae0731f964d15266e69a165b9d83',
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
        'hash' => 'e4fc92f658474871fcaaf2ae2ca99d93d8c2c89a',
    ],
    'thead-tfoot-with-styled-rows' => [
        'desc' => 'the thead and the tfoot are the same on the two pages, whatever the style of the tbody and of the rows next to them',
        'html' => '<style>tbody{color:blue;font-style:italic} .big{color:red;font-size:20pt;text-align:right}</style><page backbottom="150mm">'
            . '<table border="1" style="width:100mm"><thead><tr><th style="width:100%">thead</th></tr></thead>'
            . '<tfoot><tr><td>tfoot</td></tr></tfoot><tbody>' . str_repeat('<tr class="big"><td>row</td></tr><tr><td>row</td></tr>', 12)
            . '</tbody></table></page>',
        'hash' => '12eae47d42743ae9a504e284642cb01582b039b8',
    ],
    'rows-of-different-lengths' => [
        'desc' => 'the border of the table is around all the cells, whatever the length of the rows, and a too large colspan ends at the last column',
        'html' => '<page>' . implode(
            '',
            array_map(
                static fn ($rows) => '<table border="1" style="margin-bottom:5mm"><tr>'
                    . implode(
                        '</tr><tr>',
                        array_map(
                            static fn ($cells) => implode('', array_map(static fn ($span) => "<td colspan=\"$span\" style=\"width:20mm\">colspan $span</td>", $cells)),
                            $rows
                        )
                    )
                    . '</tr></table><br>',
                [
                    [[1], [1, 1, 1]],
                    [[1, 1], [1, 1, 1, 1], [1, 1, 1]],
                    [[5], [1, 1]],
                    [[1, 1], [5]],
                    [[1, 5], [1, 1, 1]],
                    [[3], [1, 1, 1]],
                ]
            )
        ) . '</page>',
        'hash' => '6812283108b3ee512bcb71c3143bdae3cfaa6284',
    ],
    'rows-with-only-rowspans' => [
        'desc' => 'rows with only cells on several rows, and too large rowspans: each text is in its cell, and the last text is under the table',
        'html' => '<page>' . implode(
            '',
            array_map(
                static fn ($rows) => "<table border=\"1\">$rows</table>after<br><br>",
                [
                    '<tr><td rowspan="2">rowspan 2</td></tr><tr><td>row 2</td></tr>',
                    '<tr><td rowspan="2">rowspan 2 of 1</td></tr>',
                    '<tr><td rowspan="2">rowspan 2</td><td rowspan="2">rowspan 2</td></tr><tr></tr>',
                    '<tr><td>row 1</td><td>row 1</td></tr><tr><td rowspan="5">rowspan 5 of 1</td><td rowspan="5">two<br>lines</td></tr>',
                    '<tr><td rowspan="2">rowspan 2</td></tr><tr><td rowspan="2">rowspan 2</td></tr><tr><td>row 3</td></tr>',
                    '<thead><tr><th rowspan="2">head</th></tr><tr></tr></thead><tr><td>row</td></tr>',
                ]
            )
        ) . '</page>',
        'hash' => 'ae729ea2038418e9bb2f47f570c799306d55ed44',
    ],
    'many-rows-100' => [
        'desc' => 'table with 100 rows of 4 cells, to follow the generation time',
        'html' => '<page><table border="1">' . $invoiceRows(100) . '</table></page>',
        'hash' => '254422a698379b12240977787691d2ce5b6fd23f',
        'time' => 0.202,
    ],
    'many-rows-500' => [
        'desc' => 'table with 500 rows of 4 cells, to follow the generation time',
        'html' => '<page><table border="1">' . $invoiceRows(500) . '</table></page>',
        'hash' => '414326d6c20bad4fff887b58314734b03f8a83df',
        'time' => 0.920,
    ],
    'many-rows-1000' => [
        'desc' => 'table with 1000 rows of 4 cells, to follow the generation time',
        'html' => '<page><table border="1">' . $invoiceRows(1000) . '</table></page>',
        'hash' => '44a763fc89dbcce021d74f6ab685df37e1f7c9e1',
        'time' => 2.031,
    ],
    'many-rows-5000' => [
        'desc' => 'table with 5000 rows of 4 cells, to follow the generation time',
        'html' => '<page><table border="1">' . $invoiceRows(5000) . '</table></page>',
        'hash' => 'bcf3e5d09939a378b807cd8f7eed702a352775f3',
        'time' => 9.995,
    ],
    'repeated-attributes' => [
        'desc' => 'cells with a repeated width attribute: like in HTML, the first value is kept (40 px, then 60 px)',
        'html' => '<page><table border="1"><tr><td width="40" width="200">a</td><td width=60 width="200">b</td></tr></table></page>',
        'hash' => 'e9f7a24526a16d9b4af683f72299a1eba9026aff',
    ],
];
