<?php

require dirname(__DIR__).'/fixtures.php';

return [
    'thead-tfoot-col-spans' => '<page><table border="1" cellpadding="4" cellspacing="3" align="center" style="border:solid 1mm red;background:#EFE;width:80%"><col style="width:20%" class="k"><col style="width:30%" span="2"><thead><tr><th>h1</th><th colspan="2">h2</th></tr></thead><tfoot><tr><td colspan="3">foot</td></tr></tfoot><tbody><tr><td rowspan="2" style="vertical-align:middle">r</td><td>b</td><td style="vertical-align:bottom">c</td></tr><tr><td colspan="2">d<br>e</td></tr></tbody></table><table align="right"><tr><td>right</td></tr></table></page>',
    'border-collapse' => '<page><table style="border-collapse:collapse;border:solid 1px red"><thead><tr><th style="border:solid 1px">h</th><th style="border:solid 1px">i</th></tr></thead><tr><td style="border:solid 1px">1</td><td style="border:solid 1px;width:30mm">2</td></tr><tr><td style="border:solid 1px">3</td><td style="border:solid 1px">4</td></tr></table></page>',
    'table-on-several-pages' => '<page backtop="10mm"><table style="width:100%;border:solid 1px blue;background:#FFE"><thead><tr><th>H</th><th>I</th></tr></thead><tfoot><tr><td>F</td><td>G</td></tr></tfoot>'.$tableRows(70).'</table>after</page>',
    'nested-tables-and-lists' => '<page>txt<table border="1"><tr><td><table border="1"><thead><tr><td>nh</td></tr></thead><tr><td><ul><li>x<ol><li>y</li></ol></li></ul></td></tr></table></td><td><div style="border:solid 1px red;width:30mm">d<table><tr><td>z</td></tr></table></div></td></tr></table></page>',
    'cell-too-long' => '<page><table><tr><td>'.str_repeat('a<br>',200).'</td></tr></table></page>',
    'bad-number-of-columns' => '<page><table><tr><td>a</td></tr><tr><td colspan="2">b</td><td>c</td></tr></table></page>',
    'empty-table' => '<page><table></table>x</page>',
    'border-collapse-on-several-pages' => '<page backtop="10mm"><table style="border-collapse:collapse;width:100%"><thead><tr><th style="border:solid 1px;width:30%">h</th><th style="border:solid 1px">i</th></tr></thead><tfoot><tr><td colspan="2" style="border:solid 1px">f</td></tr></tfoot>'.str_repeat('<tr style="background:#EEE"><td style="border:solid 1px">1</td><td style="border:solid 1px;vertical-align:middle">2<br>3</td></tr>',60).'</table></page>',
    'rowspan-on-several-pages' => '<page>'.str_repeat('x<br>',45).'<table border="1">'.str_repeat('<tr><td rowspan="3">r</td><td>a</td></tr><tr><td>b<br>b</td></tr><tr><td>c</td></tr>',15).'</table></page>',
    'table-in-thead' => '<page><table border="1"><thead><tr><td><table border="1"><thead><tr><td>in</td></tr></thead><tr><td>x</td></tr></table></td></tr></thead>'.str_repeat('<tr><td>row<br>row</td></tr>',50).'</table></page>',
    'table-in-page-header' => '<page backtop="25mm" backbottom="20mm"><page_header><table style="width:100%;border:solid 1px"><tr><td style="width:50%">H</td><td>[[page_cu]]</td></tr></table></page_header><page_footer><div style="border:solid 1px red">F</div></page_footer><table border="1"><thead><tr><th>t</th></tr></thead>'.str_repeat('<tr><td>row<br>row</td></tr>',60).'</table></page>',
    'colgroup' => '<page><table style="width:100mm"><colgroup><col style="width:20%"><col style="width:20mm"><col style="width:30%;background:#FEE" class="z"></colgroup><tr><td colspan="2">a</td><td class="y">b</td></tr><tr><th>1</th><th colspan="2">2</th></tr></table></page>',
    'align' => '<page><table align="middle"><tr><td>x</td></tr></table><table align="RIGHT"><tr><td>x</td></tr></table></page>',
    'col-without-width' => '<page><table><col><col style="color:red"><col style="width:20mm"><tr><td colspan="2">a</td><td>b</td></tr></table><table><thead><tr><td>only head</td></tr></thead></table><table><tr></tr></table>x</page>',
];
