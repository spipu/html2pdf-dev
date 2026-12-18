<?php

require dirname(__DIR__).'/fixtures.php';

return [
    'fields-in-form' => [
        'desc' => 'all the types of fields in a form',
        'html' => "<page><form action=\"http://localhost/x\">$fields</form>after</page>",
        'hash' => 'd3fd87893f70dac798072ba97e194df3c6f19b23',
    ],
    'fields-without-form' => [
        'desc' => 'all the types of fields outside of a form',
        'html' => "<page>$fields</page>",
        'hash' => '6f35443c473a1801de708dd4d7f615e4d017325c',
    ],
    'fields-in-nested-tables' => [
        'desc' => 'fields in the cells of a table, and of a table in this table',
        'html' => "<page><form action=\"http://localhost/x\"><table border=\"1\"><tr><td>$fields</td><td>b</td></tr><tr>"
            . "<td style=\"width:60mm\"><table><tr><td><input type=\"text\">"
            . "<select><option value=\"a\">a</option></select></td></tr></table></td><td>$fields</td></tr></table>$fields</form>"
            . "</page>",
        'hash' => 'c3f5371ba6e995ef6a8367178ccd12abb362c409',
    ],
    'form-in-table' => [
        'desc' => 'form tag in a cell, then a submit button outside of the form',
        'html' => "<page><table><tr><td><form action=\"http://localhost/y\">$fields</form></td></tr></table>"
            . "<input type=\"submit\" value=\"z\"></page>",
        'hash' => 'e4bb1b604b272c20f40d5d0f3c9594577a78a27d',
    ],
    'aligned-fields' => [
        'desc' => 'fields in a text aligned on the right, and in a centered text',
        'html' => "<page><div style=\"text-align:right;width:100mm;border:solid 1px red\">abc <input type=\"text\"> def<br>"
            . "<select>\n <option value=\"1\">one</option>\n <option value=\"2\">two</option>\n</select> xyz</div>"
            . "<div style=\"text-align:center\">$fields</div></page>",
        'hash' => 'a2dc92eaae660651810cfac6e34f8d5792b9645b',
    ],
    'form-in-nobreak' => [
        'desc' => 'form in a nobreak tag: its content is measured before being drawn',
        'html' => "<page><nobreak><form>$fields</form></nobreak></page>",
        'hash' => '98b4f186fb32a62b17df3c926e9247e1078782d0',
    ],
    'select-at-the-end-of-line' => [
        'desc' => 'select tag that does not fit at the end of the line, with spaces between its options',
        'html' => "<page><div style=\"text-align:right;width:51mm\"><input type=\"text\" style=\"width:50mm\">"
            . "<select>\n <option value=\"1\">one</option>\n <option value=\"2\">two</option>\n</select></div></page>",
        'hash' => '586c05da18b5b6bba89df35db378afdbe6200d90',
    ],
    'option-without-value' => [
        'desc' => 'option tags without value: all of them are kept',
        'html' => '<page><select><option>one</option><option>two</option><option>three</option></select></page>',
        'hash' => '51ed790361e551f8254d45105eced111f6bb558f',
    ],
    'empty-textarea' => [
        'desc' => 'textarea tag without content',
        'html' => '<page><textarea name="a"></textarea>after</page>',
        'hash' => '2dfe998789d4cd151a5c9918835c8f00ece2b078',
    ],
    'empty-option' => [
        'desc' => 'option tag with a value and without label',
        'html' => '<page><select name="a"><option value="1"></option><option value="2">b</option></select>after</page>',
        'hash' => 'dc85d73e2341436b3a698808e36376a0b22534cc',
    ],
    'html-in-textarea' => [
        'desc' => 'HTML tags in a textarea',
        'html' => '<page><textarea name="a">a<b>b</b>c</textarea>after</page>',
        'hash' => '2249ee95fdc9ec9d06aa2ee1816a841a07d693ca',
    ],
    'input-default-type' => [
        'desc' => 'input tag without type or with a type in upper case, and multiple attribute without value',
        'html' => '<page><form><input name="a" value="b"><input name="c" type="TEXT">'
            . '<select name="d" multiple size="2"><option value="1">x</option></select></form></page>',
        'hash' => 'a00f95bbd2d8d2e131ed8de78cba1c03e729833c',
    ],
];
