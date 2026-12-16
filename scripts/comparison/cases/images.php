<?php

require dirname(__DIR__).'/fixtures.php';

return [
    'float-and-table' => '<page><img src="'.$logo.'" style="float:left;width:30mm">text<div style="width:50mm;border:solid 1px">d</div><table><tr><td>t</td></tr></table></page>',
    'sizes' => '<page>a'.$image().'b'.$image('width:20mm').$image('height:20mm').$image('width:20mm;height:30mm').$image('max-width:15mm').$image('width:50mm;max-height:8mm').$image('width:50mm;max-width:30mm;height:20mm;max-height:10mm').$image('','width="50" height="20"').'c<br>'.$image('width:10mm;margin:3mm;border:solid 1mm red').$image('width:50%').'</page>',
    'floats' => '<page>'.$image('float:left;width:40mm;margin:2mm').$lorem.$image('float:right;width:30mm').$lorem.'x'.$image('float:left;width:20mm').'y'.$lorem.$image('width:20mm','align="right"').$lorem.'</page>',
    'in-text' => '<page>'.str_repeat('word '.$image('width:45mm'),30).'<div style="text-align:center">c'.$image('width:20mm').'</div><div style="text-align:right">r'.$image('width:20mm').$image('float:right;width:20mm').'</div><div style="overflow:hidden;width:30mm;height:10mm">'.$image('width:60mm').'</div></page>',
    'in-containers' => '<page><table border="1"><tr><td>'.$image('width:20mm').'t'.$image('float:left;width:10mm').'u</td><td>'.$image('width:200mm').'</td></tr></table><ul><li>'.$image('width:20mm').'</li></ul><ul style="list-style-image:url('.$logo.')"><li style="font-size:40pt">big</li></ul></page>',
    'in-links' => '<page><a name="top">t</a><a href="http://x.y/?a=1&amp;b=2">l'.$image('width:20mm').'</a><a href="#down">d'.$image('width:10mm').'</a>'.$image('width:5mm').'<br><br><a name="down">down</a><a href="#top">up</a></page>',
    'data-uri' => '<page><img src="data:image/gif;base64,'.base64_encode(file_get_contents($logo)).'" style="width:20mm"></page>',
    'missing' => '<page>a<img src="/none.gif">b</page>',
    'bigger-than-the-page' => '<page>a'.$image('width:300mm;height:500mm').'b</page>',
    'height-only' => '<page>a'.$image('height:12mm').'b<table><tr><td>'.$image('height:9mm;max-width:5mm').'</td></tr></table></page>',
    'on-several-pages' => '<page><div style="border:solid 1px">'.str_repeat('text '.$image('width:30mm'),90).'</div><div style="border:solid 1px">'.str_repeat('<p>par</p><hr>',60).'</div></page>',
    'missing-gray-area' => ['html' => $missingImages, 'before' => static fn ($pdf) => $pdf->setTestIsImage(false)],
    'missing-with-fallback' => ['html' => $missingImages, 'before' => static fn ($pdf) => $pdf->setTestIsImage(false)->setFallbackImage($logo)],
    'missing-fallback' => ['html' => $missingImages, 'before' => static fn ($pdf) => $pdf->setTestIsImage(false)->setFallbackImage('/missing.gif')],
];
