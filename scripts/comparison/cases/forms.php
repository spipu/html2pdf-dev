<?php

require dirname(__DIR__).'/fixtures.php';

return [
    'fields-in-form' => [
        'desc' => 'all the types of fields in a form',
        'html' => "<page><form action=\"http://localhost/x\">$fields</form>after</page>",
        'hash' => 'afb97181cd84b6ea7b335718d2c8cee1184e5df3',
    ],
    'fields-without-form' => [
        'desc' => 'all the types of fields outside of a form',
        'html' => "<page>$fields</page>",
        'hash' => 'fd1a9123b78ccd87f8fcf4ce4756ff4b36e5aa5a',
    ],
    'fields-in-nested-tables' => [
        'desc' => 'fields in the cells of a table, and of a table in this table',
        'html' => "<page><form action=\"http://localhost/x\"><table border=\"1\"><tr><td>$fields</td><td>b</td></tr><tr>"
            . "<td style=\"width:60mm\"><table><tr><td><input type=\"text\">"
            . "<select><option value=\"a\">a</option></select></td></tr></table></td><td>$fields</td></tr></table>$fields</form>"
            . "</page>",
        'hash' => '606a2ca5dc6634d0190c7de1a296d2466ba44de5',
    ],
    'form-in-table' => [
        'desc' => 'form tag in a cell, then a submit button outside of the form',
        'html' => "<page><table><tr><td><form action=\"http://localhost/y\">$fields</form></td></tr></table>"
            . "<input type=\"submit\" value=\"z\"></page>",
        'hash' => '1f5778c7e73cbfc82140f5c98e3a2e90c5eedc11',
    ],
    'aligned-fields' => [
        'desc' => 'fields in a text aligned on the right, and in a centered text',
        'html' => "<page><div style=\"text-align:right;width:100mm;border:solid 1px red\">abc <input type=\"text\"> def<br>"
            . "<select>\n <option value=\"1\">one</option>\n <option value=\"2\">two</option>\n</select> xyz</div>"
            . "<div style=\"text-align:center\">$fields</div></page>",
        'hash' => 'ec2c626e089325b84b6f31e09f4b68cf1e781399',
    ],
    'form-in-nobreak' => [
        'desc' => 'form in a nobreak tag: its content is measured before being drawn',
        'html' => "<page><nobreak><form>$fields</form></nobreak></page>",
        'hash' => '9812bfd5f877804ce14c42afbcbe2395897c8af4',
    ],
    'select-at-the-end-of-line' => [
        'desc' => 'select tag that does not fit at the end of the line, with spaces between its options',
        'html' => "<page><div style=\"text-align:right;width:51mm;$border\"><input type=\"text\" style=\"width:50mm\">"
            . "<select>\n <option value=\"1\">one</option>\n <option value=\"2\">two</option>\n</select></div></page>",
        'hash' => 'a0b1a3709a0ec79f28a2c56abeb3ec7bfeaaf09f',
    ],
    'option-without-value' => [
        'desc' => 'option tags without value: all of them are kept',
        'html' => '<page><select><option>one</option><option>two</option><option>three</option></select></page>',
        'hash' => '2f0b38354ef7785f481534f6db8947f37ac9586d',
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
];
