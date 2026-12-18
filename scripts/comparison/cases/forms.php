<?php

require dirname(__DIR__).'/fixtures.php';

return [
    'fields-in-form' => [
        'desc' => 'all the types of fields in a form',
        'html' => "<page><form action=\"http://localhost/x\">$fields</form>after</page>",
        'hash' => '24fd4eefc415fbfdcb8311214bc27e1bfc24f7c2',
    ],
    'fields-without-form' => [
        'desc' => 'all the types of fields outside of a form',
        'html' => "<page>$fields</page>",
        'hash' => '81ae9d5654b2c816418e38ca968db79b3f1ee3a0',
    ],
    'fields-in-nested-tables' => [
        'desc' => 'fields in the cells of a table, and of a table in this table',
        'html' => "<page><form action=\"http://localhost/x\"><table border=\"1\"><tr><td>$fields</td><td>b</td></tr><tr>"
            . "<td style=\"width:60mm\"><table><tr><td><input type=\"text\">"
            . "<select><option value=\"a\">a</option></select></td></tr></table></td><td>$fields</td></tr></table>$fields</form>"
            . "</page>",
        'hash' => '9df05650a3b0fc5afc5ece0c6cfda952fce3fd56',
    ],
    'form-in-table' => [
        'desc' => 'form tag in a cell, then a submit button outside of the form',
        'html' => "<page><table><tr><td><form action=\"http://localhost/y\">$fields</form></td></tr></table>"
            . "<input type=\"submit\" value=\"z\"></page>",
        'hash' => 'c3611f957e792802f6a2a8c982feb3bcbbc3e957',
    ],
    'aligned-fields' => [
        'desc' => 'fields in a text aligned on the right, and in a centered text',
        'html' => "<page><div style=\"text-align:right;width:100mm;border:solid 1px red\">abc <input type=\"text\"> def<br>"
            . "<select>\n <option value=\"1\">one</option>\n <option value=\"2\">two</option>\n</select> xyz</div>"
            . "<div style=\"text-align:center\">$fields</div></page>",
        'hash' => '180f6923804ee756dec3c4cc637ad3f7f3bb728c',
    ],
    'form-in-nobreak' => [
        'desc' => 'form in a nobreak tag: its content is measured before being drawn',
        'html' => "<page><nobreak><form>$fields</form></nobreak></page>",
        'hash' => '82863789ada33fb64b1a81fc061b274a8512e853',
    ],
    'select-at-the-end-of-line' => [
        'desc' => 'select tag that does not fit at the end of the line, with spaces between its options',
        'html' => "<page><div style=\"text-align:right;width:51mm\"><input type=\"text\" style=\"width:50mm\">"
            . "<select>\n <option value=\"1\">one</option>\n <option value=\"2\">two</option>\n</select></div></page>",
        'hash' => 'e94087f5b8eba0b9ffe19020bf30101ba516c5ca',
    ],
    'option-without-value' => [
        'desc' => 'option tags without value: all of them are kept',
        'html' => '<page><select><option>one</option><option>two</option><option>three</option></select></page>',
        'hash' => '51ed790361e551f8254d45105eced111f6bb558f',
    ],
    'empty-textarea' => [
        'desc' => 'textarea tag without content',
        'html' => '<page><textarea name="a"></textarea>after</page>',
        'hash' => '9e3f6760cd864adcfd93340e5d1877f0b24905e5',
    ],
    'empty-option' => [
        'desc' => 'option tag with a value and without label',
        'html' => '<page><select name="a"><option value="1"></option><option value="2">b</option></select>after</page>',
        'hash' => 'ffdc77b93c716acfdffa664f7f155f5ac6cdcd68',
    ],
    'html-in-textarea' => [
        'desc' => 'HTML tags in a textarea',
        'html' => '<page><textarea name="a">a<b>b</b>c</textarea>after</page>',
        'hash' => 'da169b28a73ad333d641ca398d3bc09107e55047',
    ],
    'input-default-type' => [
        'desc' => 'input tag without type or with a type in upper case, and multiple attribute without value',
        'html' => '<page><form><input name="a" value="b"><input name="c" type="TEXT">'
            . '<select name="d" multiple size="2"><option value="1">x</option></select></form></page>',
        'hash' => '53c331a9e561bcc51146d93ba1bc571722ddff51',
    ],
];
