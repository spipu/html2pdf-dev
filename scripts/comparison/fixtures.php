<?php

// HTML contents shared by the comparison cases

// the limits of the texts must be visible: a border on each block, and a line on the full width of a page, or of each page
$border = 'border:solid 1px #999';
$ruler = '<page_header><hr></page_header>';

$logo = dirname(__DIR__, 2).'/html2pdf/examples/res/logo.gif';
$fields = '<input type="text"><input type="text" name="Foo" value="v" readonly="readonly"><input type="checkbox"><input type="checkbox" name="c" value="x" checked="checked"><input type="radio" name="r" value="1"><input type="radio" name="r" checked="checked"><input type="hidden" name="h" value="1"><br><input type="submit" value="Go"><input type="reset" value="R" style="width:30mm;height:12mm"><input type="button" value="B" onclick="print()"><input type="unknown" value="u"><br><select><option value="1">one</option><option value="2">two</option></select><select name="m" multiple="multiple"><option value="1">one</option></select><select name="s4" size="4" style="width:20mm"><option value="1">one</option></select><textarea>hello</textarea><textarea name="t" rows="2" cols="10" readonly="readonly">world</textarea>';
$tableRows = fn ($number) => str_repeat('<tr><td style="width:50%">cell '.$number.' lorem ipsum dolor sit amet</td><td>b</td></tr>', $number);
$invoiceRows = fn ($number) => str_repeat('<tr><td style="width:30mm">REF-123</td><td style="width:40mm">2026-12-18</td><td style="width:30mm;text-align:right">12.50 EUR</td><td style="width:60mm">Item number</td></tr>', $number);
$lists = '';
foreach (['lower-alpha', 'upper-alpha', 'upper-roman', 'lower-roman', 'decimal', 'square', 'circle', 'disc', 'none', 'bad'] as $style) {
    $lists .= "<ul style=\"list-style-type:$style\"><li>a</li><li>b<ol style=\"list-style-type:$style\"><li>c</li></ol></li></ul>";
    $lists .= "<ol style=\"list-style-type:$style;start:17\">".str_repeat('<li>x</li>', 14).'</ol>';
}
$headerFooter = '<page_header>H [[page_cu]]/[[page_nb]]<div style="text-align:right;'.$border.'">r</div></page_header><page_footer><table border="1" style="width:100%"><tr><td>F</td><td>[[page_cu]]</td></tr></table></page_footer>';
$lines = str_repeat('line<br>',130);
$draw = fn ($style, $content = '<rect x="1mm" y="1mm" w="10mm" h="10mm" style="fill:#F00"></rect>') => "<draw style=\"$style\">$content</draw>";
$barcodes = 'a<barcode type="EAN13" value="45" style="width:30mm;height:6mm;color:#770000;font-size:4mm"></barcode>b<barcode></barcode><barcode type="c39" value="ABC" label="none"></barcode><barcode type="C128" value="" style="width:20mm"></barcode><barcode dimension="2D" type="DATAMATRIX" value="x y" style="width:20mm;height:20mm"></barcode><barcode dimension="2D" type="QRCODE,H" value="z" label="none" style="height:15mm;width:15mm"></barcode>c<br>';
$qrcodes = 'a<qrcode value="hello  world"></qrcode>b<qrcode value=""></qrcode><qrcode></qrcode><qrcode value="x" ec="L" style="width:20mm;border:none"></qrcode><qrcode value="x" ec="bad" style="height:25mm;background-color:yellow;color:red;border:solid 1px"></qrcode>c<br>';
$image = fn ($style = '', $attributes = '') => "<img src=\"$logo\" style=\"$style\" $attributes>";
$lorem = str_repeat('lorem ipsum dolor ',60);
$missingImages = '<page>a<img src="/none.gif" style="width:20mm">b<table><tr><td><img src="/none.gif"></td></tr></table><ul style="list-style-image:url(/none.gif)"><li>x</li></ul></page>';
$headings = '';
for ($level = 1; $level < 7; $level++) {
    $headings .= "t<h$level>Title $level</h$level>";
    $headings .= "<h$level style=\"margin:5mm;text-align:center;color:red;font-size:15pt;font-weight:normal\">T <b>b</b><br>two</h$level>";
}
$paragraphs = 'a<p>one</p><p>two</p>b<p style="margin:5mm 10mm 3mm 20mm;padding:2mm;text-indent:15mm;text-align:justify">'.$lorem.'</p><ul><li>l</li></ul><p style="text-align:right">r<br>s</p><p></p>';
$horizontalLines = 'a<br>b<br/><br>c<hr>d<hr style="height:3mm;background:#F00;border:solid 1mm blue"><hr style="color:green;width:50%"><hr style="height:0;border:dashed 1px">e<br style="font-size:30pt">f';
$links = 'x<a href="http://a.b/?c=1&amp;d=2">ext</a><a href="#in" style="color:red;text-decoration:none">in</a><a name="n1">n1</a><a name="n1">again</a><a href="#missing">m</a><a>empty</a><a name="n2" href="#n1">both</a><a href="#">hash</a><a href="#a#b">dbl</a><a href="mailto:x@y.z"><b>mail</b> '.$image('width:10mm').'</a>y<br>';
$longWord = str_repeat('abcdefghij',25);
$accents = str_repeat('éàü ñandú œuvre ',20);
$spaces = str_repeat('a  b   c    ',30);
$words = str_repeat('word ',3500);
