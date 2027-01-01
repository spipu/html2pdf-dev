<?php

require dirname(__DIR__).'/fixtures.php';

return [
    'fields-in-form' => [
        'desc' => 'all the types of fields in a form',
        'html' => "<page><form action=\"http://localhost/x\">$fields</form>after</page>",
        'hash' => '044e1a08fa27a6a334099c0983d6915416e25d1a',
    ],
    'fields-without-form' => [
        'desc' => 'all the types of fields outside of a form',
        'html' => "<page>$fields</page>",
        'hash' => '991916c74e0a3e844bf074a8971574d1335e2dd9',
    ],
    'fields-in-nested-tables' => [
        'desc' => 'fields in the cells of a table, and of a table in this table',
        'html' => "<page><form action=\"http://localhost/x\"><table border=\"1\"><tr><td>$fields</td><td>b</td></tr><tr>"
            . "<td style=\"width:60mm\"><table><tr><td><input type=\"text\">"
            . "<select><option value=\"a\">a</option></select></td></tr></table></td><td>$fields</td></tr></table>$fields</form>"
            . "</page>",
        'hash' => '3b72b2d57999bfd74d4f3a9972944632fceacf72',
    ],
    'form-in-table' => [
        'desc' => 'form tag in a cell, then a submit button outside of the form',
        'html' => "<page><table><tr><td><form action=\"http://localhost/y\">$fields</form></td></tr></table>"
            . "<input type=\"submit\" value=\"z\"></page>",
        'hash' => '55293d5eab5a67996be715339c811ed7541b3155',
    ],
    'aligned-fields' => [
        'desc' => 'fields in a text aligned on the right, and in a centered text',
        'html' => "<page><div style=\"text-align:right;width:100mm;border:solid 1px red\">abc <input type=\"text\"> def<br>"
            . "<select>\n <option value=\"1\">one</option>\n <option value=\"2\">two</option>\n</select> xyz</div>"
            . "<div style=\"text-align:center\">$fields</div></page>",
        'hash' => '878b20cbc54d695d2e66c423c078bda0e123b034',
    ],
    'form-in-nobreak' => [
        'desc' => 'form in a nobreak tag: its content is measured before being drawn',
        'html' => "<page><nobreak><form>$fields</form></nobreak></page>",
        'hash' => 'a711e922a9e632ade33b41a738e4c8c0f8427db9',
    ],
    'select-at-the-end-of-line' => [
        'desc' => 'select tag that does not fit at the end of the line, with spaces between its options',
        'html' => "<page><div style=\"text-align:right;width:51mm;$border\"><input type=\"text\" style=\"width:50mm\">"
            . "<select>\n <option value=\"1\">one</option>\n <option value=\"2\">two</option>\n</select></div></page>",
        'hash' => '93876bf8c02bcc954dc70c667c6f283f795fcec7',
    ],
    'option-without-value' => [
        'desc' => 'option tags without value: all of them are kept',
        'html' => '<page><select><option>one</option><option>two</option><option>three</option></select></page>',
        'hash' => '3cf7ff50cb0c41d484a53d2adb3b7cbb8605e8fd',
    ],
    'empty-textarea' => [
        'desc' => 'textarea tag without content',
        'html' => '<page><textarea name="a"></textarea>after</page>',
        'hash' => '6e792ef978232255a363b53697d86d9a4863f31f',
    ],
    'empty-option' => [
        'desc' => 'option tag with a value and without label',
        'html' => '<page><select name="a"><option value="1"></option><option value="2">b</option></select>after</page>',
        'hash' => 'eebbd08147a595d95bd1b8ec79bdd169c320e194',
    ],
    'html-in-textarea' => [
        'desc' => 'HTML tags in a textarea',
        'html' => '<page><textarea name="a">a<b>b</b>c</textarea>after</page>',
        'hash' => 'e25f4699a8a8a15f2e716b5b68238fae71fe57dd',
    ],
    'input-default-type' => [
        'desc' => 'input tag without type or with a type in upper case, and multiple attribute without value',
        'html' => '<page><form><input name="a" value="b"><input name="c" type="TEXT">'
            . '<select name="d" multiple size="2"><option value="1">x</option></select></form></page>',
        'hash' => 'ed0c5adcddf309a04b7ce7a5781e9e922601566e',
    ],
    'styles-of-the-fields' => [
        'desc' => 'color, size and alignment of the text, and borders of the fields: a thin one does not disappear',
        'html' => '<page><form action="">' . implode(
            '<br>',
            array_map(
                static fn ($index, $style) => "<input type=\"text\" name=\"f$index\" value=\"$style\" style=\"width:120mm;$style\">",
                range(0, 6),
                [
                    'color:#F00',
                    'font-size:16pt',
                    'text-align:right',
                    'border:solid 0.1mm #00F',
                    'border:dashed 1mm #0A0',
                    'border-width:0',
                    'background:#FF0;border:dotted 1mm #F00',
                ]
            )
        ) . '<br><textarea name="t" rows="2" cols="30" style="color:#00F;border:solid 0.1mm #F00">text</textarea></form></page>',
        'hash' => '09d24089693c8f3a3eb382fae66d5f76324f2fb8',
    ],
];
