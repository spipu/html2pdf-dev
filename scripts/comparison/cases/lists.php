<?php

require dirname(__DIR__).'/fixtures.php';

return [
    'simple' => '<page>a<ul style="width:60mm"><li>one</li></ul></page>',
    'nested' => '<page>a<ul style="width:60mm"><li>one</li><li>two<ol style="list-style-type:upper-roman"><li>i</li><li>ii '.str_repeat('long ',30).'</li></ol></li></ul><ol><li style="list-style:square">sq</li><li>n</li></ol>'.str_repeat('<ul><li>'.str_repeat('item ',80).'</li></ul>',30).'</page>',
    'styles' => "<page>$lists</page>",
    'image-bullets' => '<page><ul style="list-style-image:url('.$logo.');border:solid 1px red;background:#EEE"><li style="border:solid 1px blue;background:#FEE;text-transform:uppercase">a b</li><li>c</li></ul><ul style="text-transform:uppercase"><li>up</li></ul></page>',
    'around-other-tags' => '<page>t<ul><li>a</li></ul>t<p>p</p><ul><li>b</li></ul><ol><li>c</li></ol><ol><li>d</li></ol><ul><li>e</li></ul><p>q</p><div><ul><li>f<table><tr><td><ol><li>g</li></ol></td></tr></table></li></ul></div></page>',
    'roman-numbers' => '<page><ol style="start:1985;list-style-type:lower-roman">'.str_repeat('<li>r</li>',10).'</ol><ol style="start:3999;list-style-type:upper-roman"><li>r</li><li>s</li></ol><ol style="start:-3"><li>n</li></ol></page>',
    'long-numbers' => '<page><ol style="list-style-type:lower-alpha;start:24">'.str_repeat('<li>r</li>',40).'</ol><ol style="list-style-type:lower-roman;start:1">'.str_repeat('<li>r</li>',120).'</ol></page>',
    'in-centered-text' => '<page><div style="text-align:center">a<ul style="width:50mm"><li>b</li><li><img src="'.$logo.'" style="width:10mm"></li></ul></div><ul><li></li><li>x <b>y</b><br>z</li></ul></page>',
    'roman-limit' => '<page><ol style="list-style-type:upper-roman;start:3998"><li>a</li><li>b</li><li>c</li></ol></page>',
];
