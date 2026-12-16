<?php

require dirname(__DIR__).'/fixtures.php';

return [
    'draw-in-table' => '<page><table><tr><td><draw style="width:50mm;height:50mm"><rect x="1mm" y="1mm" w="10mm" h="10mm"></rect></draw></td></tr></table></page>',
    'draw-and-nobreak' => '<page><draw style="width:50mm;height:30mm;border:solid 1px red;background:#EEF"><rect x="1mm" y="1mm" w="10mm" h="10mm" style="fill:#F00"></rect></draw><nobreak>nb<hr style="color:red">x</nobreak></page>',
    'draw-positions' => '<page>a'.$draw('width:50mm;height:20mm;border:solid 1mm blue;background:#EEF').'b'.$draw('display:inline;width:30mm;height:10mm').'c'.$draw('margin:auto;width:40mm;height:10mm;background:#EEE').$draw('position:absolute;left:100mm;top:100mm;width:20mm;height:20mm;background:#DDD').$draw('position:relative;left:10mm;width:20mm;height:20mm;background:#CCC').'d'.$draw('width:100%;height:5mm;background:#BBB').'e</page>',
    'draw-on-several-pages' => '<page backbottom="10mm">'.str_repeat('x'.$draw('width:60mm;height:45mm;border:dotted 1px red'),12).str_repeat($draw('display:inline;width:60mm;height:30mm;background:#EEE'),12).'<div style="overflow:hidden;height:20mm;width:50mm">'.$draw('width:100mm;height:50mm;background:#FEE').'</div>'.$draw('width:50mm;height:400mm').'</page>',
    'draw-in-justified-text' => '<page><div style="text-align:justify;width:60mm">'.str_repeat('lorem ipsum ',12).'<br>a b c'.$draw('width:10mm;height:5mm').'d</div><div style="text-align:right">z '.$draw('display:inline;width:10mm;height:5mm').'</div></page>',
    'draw-in-draw' => '<page>'.$draw('width:50mm;height:20mm',$draw('width:5mm;height:5mm')).'</page>',
    'draw-without-width' => '<page>'.$draw('height:20mm').'x</page>',
    'draw-inline-wrap' => '<page>'.str_repeat('some words '.$draw('display:inline;width:55mm;height:10mm;background:#EEE'),9).'</page>',
];
