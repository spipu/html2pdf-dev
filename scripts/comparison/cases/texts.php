<?php

require dirname(__DIR__).'/fixtures.php';

return [
    'justified-with-table' => '<page><div style="text-align:justify;width:70mm">'.str_repeat('lorem ipsum dolor ',20).'<table><tr><td>x</td></tr></table>'.str_repeat('sit amet ',20).'</div><pre style="border:solid 1px">a
  b</pre><pre>c</pre></page>',
    'alignments-and-long-words' => "<page>$lorem$longWord $lorem<div style=\"width:40mm;text-align:justify\">$lorem $longWord x</div><div style=\"width:40mm;text-align:right\">$spaces</div><div style=\"width:40mm;text-align:center;line-height:8mm\">$accents</div><p style=\"width:30mm\">a ".str_repeat('b ',80)."</p></page>",
    'styles' => "<page><span style=\"text-transform:uppercase\">$accents</span> <span style=\"text-transform:capitalize;background:#FEE\">$accents</span><span style=\"text-transform:lowercase;background-image:url($logo)\">ABC DÉF</span><sup>sup $lorem</sup><sub style=\"background:yellow\">sub</sub> <big>big <small>small $lorem</small></big><b>b</b><i> i </i> <u>u</u><span style=\"font-size:30pt\">huge</span> t [[page_cu]]/[[page_nb]]</page>",
    'on-several-pages' => "<page backbottom=\"15mm\"><page_footer>".str_repeat('foot ',60)."</page_footer>".str_repeat($lorem,14)."<div style=\"overflow:hidden;height:20mm;text-align:justify\">".str_repeat($lorem,3)."</div><div style=\"text-align:justify\">".str_repeat("$lorem [[page_cu]] ",9)."</div></page>",
    'in-cells' => "<page><table border=\"1\"><tr><td style=\"width:40mm;text-align:justify\">$lorem</td><td style=\"width:20mm\">$longWord b</td><td style=\"width:60mm;text-align:center\">$spaces</td></tr></table><div style=\"text-align:justify;width:60mm\">".$image('float:left;width:20mm')."$lorem</div></page>",
    'long-sentence' => '<page><div style="width:10mm">'.str_repeat('word ',1100).'</div></page>',
    'long-preformatted' => "<page><pre>$longWord $lorem</pre><code>$lorem</code></page>",
    'narrow-block-on-several-pages' => '<page><div style="width:8mm">'.$words.'</div></page>',
    'multiple-spaces' => '<page><div style="width:21mm">'.str_repeat(' a   bbbbbbbbb  c ',20).'</div><div style="width:30mm;text-align:justify">   '.str_repeat('xx  yyyyyyyyyyyyyy   ',20).'</div><div style="width:15mm">'.str_repeat('     ',60).'</div></page>',
    'tags-that-end-a-line' => '<page><div style="text-align:right">abc <table><tr><th>t</th></tr></table> def <ul><li>x</li></ul> ghi <nobreak>n</nobreak> j <hr> k <fieldset>f</fieldset></div><p style="text-align:center">a<page_header>z</page_header>b</p></page>',
    'blocks-on-several-pages' => '<page backtop="10mm"><div style="border:solid 1px red;width:60mm;background:#EEE">'.str_repeat($lorem,9).'</div><p style="text-align:justify">'.str_repeat($lorem,12).'</p><div style="text-align:center;border:solid 1px">'.str_repeat("aa bb cccccc ",900).'</div></page>',
    'containers-on-several-pages' => '<page><ul><li>'.str_repeat($lorem,4).'</li></ul><h1>'.str_repeat('title ',300).'</h1><blockquote style="border:solid 1px">'.str_repeat('quote ',3000).'</blockquote><span style="background:yellow">'.str_repeat('span ',2500).'</span></page>',
];
