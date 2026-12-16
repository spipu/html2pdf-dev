<?php

require dirname(__DIR__).'/fixtures.php';

return [
    'table-in-centered-paragraph' => '<page><p style="text-align:center">before <table><tr><td>t</td></tr></table> after</p><div style="text-align:center">x<table align="center"><tr><td>t</td></tr></table></div></page>',
    'headings' => "<page>$headings<table><tr><td>$headings</td><td style=\"text-align:right\"><h2>x</h2></td></tr></table><div>$headings</div></page>",
    'paragraphs' => "<page>$paragraphs<table style=\"width:100%\"><tr><td style=\"width:50%\">$paragraphs</td><td>$paragraphs</td></tr></table><div style=\"width:80mm\">$paragraphs</div></page>",
    'on-several-pages' => "<page backtop=\"10mm\" backbottom=\"10mm\"><p style=\"margin-left:20mm;text-indent:10mm\">$lorem$lorem$lorem$lorem$lorem$lorem$lorem$lorem$lorem$lorem$lorem$lorem</p><h1>".str_repeat('big title ',80)."</h1>".str_repeat('<h3>h</h3><p>p</p>',40)."</page>",
    'with-floats' => '<page><p style="text-indent:10mm">'.$image('float:left;width:40mm').$lorem.'</p><h1>'.$image('width:20mm').'h <a href="#z">l</a></h1><p>'.$image('float:right;width:40mm').$lorem.'</p></page>',
    'horizontal-lines' => "<page>$horizontalLines<table border=\"1\"><tr><td style=\"width:50mm\">$horizontalLines</td><td>$horizontalLines</td></tr></table><div style=\"text-align:center;width:80mm;font-size:20pt\">$horizontalLines</div><p style=\"text-align:right\">$horizontalLines</p></page>",
    'horizontal-lines-on-several-pages' => '<page backbottom="10mm">'.str_repeat('x<hr>',60).str_repeat('<br>',80).'<div style="overflow:hidden;height:10mm">'.str_repeat('o<br>',9).'</div>'.$image('float:left;width:30mm').'f<br>g<hr>h<br></page>',
    'without-margins' => '<page><p style="margin:0;padding:0">a</p><p style="margin:0">b</p><h2 style="margin:0">t</h2></page>',
];
