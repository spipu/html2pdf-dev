<?php

require dirname(__DIR__).'/fixtures.php';

return [
    'fields-in-form' => [
        'desc' => 'all the types of fields in a form',
        'html' => "<page><form action=\"http://localhost/x\">$fields</form>after</page>",
        'hash' => '0d9644d073d5fbe506506b4b6211aa50ec710c87',
    ],
    'fields-without-form' => [
        'desc' => 'all the types of fields outside of a form',
        'html' => "<page>$fields</page>",
        'hash' => '90aff94889e54971efa6909126e9c0334b9680d6',
    ],
    'fields-in-nested-tables' => [
        'desc' => 'fields in the cells of a table, and of a table in this table',
        'html' => "<page><form action=\"http://localhost/x\"><table border=\"1\"><tr><td>$fields</td><td>b</td></tr><tr>"
            . "<td style=\"width:60mm\"><table><tr><td><input type=\"text\">"
            . "<select><option value=\"a\">a</option></select></td></tr></table></td><td>$fields</td></tr></table>$fields</form>"
            . "</page>",
        'hash' => 'ad52e86f4b89e62250d2e6b264f2cd46bd779b98',
    ],
    'form-in-table' => [
        'desc' => 'form tag in a cell, then a submit button outside of the form',
        'html' => "<page><table><tr><td><form action=\"http://localhost/y\">$fields</form></td></tr></table>"
            . "<input type=\"submit\" value=\"z\"></page>",
        'hash' => 'a723fd4920ce76765add1379e054f1ccafddcf98',
    ],
    'aligned-fields' => [
        'desc' => 'fields in a text aligned on the right, and in a centered text',
        'html' => "<page><div style=\"text-align:right;width:100mm;border:solid 1px red\">abc <input type=\"text\"> def<br>"
            . "<select>\n <option value=\"1\">one</option>\n <option value=\"2\">two</option>\n</select> xyz</div>"
            . "<div style=\"text-align:center\">$fields</div></page>",
        'hash' => 'aed730390ab7e00a4e3d20f689bf042a30ab8ee0',
    ],
    'form-in-nobreak' => [
        'desc' => 'form in a nobreak tag: its content is measured before being drawn',
        'html' => "<page><nobreak><form>$fields</form></nobreak></page>",
        'hash' => '78901fc682dc879b4e821dd2c18a0f3ce2b7e01a',
    ],
    'select-at-the-end-of-line' => [
        'desc' => 'select tag that does not fit at the end of the line, with spaces between its options',
        'html' => "<page><div style=\"text-align:right;width:51mm\"><input type=\"text\" style=\"width:50mm\">"
            . "<select>\n <option value=\"1\">one</option>\n <option value=\"2\">two</option>\n</select></div></page>",
        'hash' => '359c00f553f66a0275d7963279a1d39dfe609fe3',
    ],
    'option-without-value' => [
        'desc' => 'option tags without value: all of them are kept',
        'html' => '<page><select><option>one</option><option>two</option><option>three</option></select></page>',
        'hash' => 'fbb25d929c22619b3189efa3cc6e1d77c6ff7c5d',
    ],
    'empty-textarea' => [
        'desc' => 'textarea tag without content',
        'html' => '<page><textarea name="a"></textarea>after</page>',
        'hash' => '7618d5f82691e6730688c056198a939c2ed3f4c5',
    ],
    'empty-option' => [
        'desc' => 'option tag with a value and without label',
        'html' => '<page><select name="a"><option value="1"></option><option value="2">b</option></select>after</page>',
        'hash' => 'a544995ea9340b0a038e172c6bfc940825b31806',
    ],
    'html-in-textarea' => [
        'desc' => 'HTML tags in a textarea',
        'html' => '<page><textarea name="a">a<b>b</b>c</textarea>after</page>',
        'hash' => '13de6992dad54dc137142a47040b9d457388e95e',
    ],
    'input-default-type' => [
        'desc' => 'input tag without type or with a type in upper case, and multiple attribute without value',
        'html' => '<page><form><input name="a" value="b"><input name="c" type="TEXT">'
            . '<select name="d" multiple size="2"><option value="1">x</option></select></form></page>',
        'hash' => '87a0fbf128a3f97abcf90f54c35e613ebcc53b2d',
    ],
];
