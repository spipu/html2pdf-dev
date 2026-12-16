<?php

require dirname(__DIR__).'/fixtures.php';

return [
    'fields-in-form' => "<page><form action=\"http://localhost/x\">$fields</form>after</page>",
    'fields-without-form' => "<page>$fields</page>",
    'fields-in-nested-tables' => "<page><form action=\"http://localhost/x\"><table border=\"1\"><tr><td>$fields</td><td>b</td></tr><tr><td style=\"width:60mm\"><table><tr><td><input type=\"text\"><select><option value=\"a\">a</option></select></td></tr></table></td><td>$fields</td></tr></table>$fields</form></page>",
    'form-in-table' => "<page><table><tr><td><form action=\"http://localhost/y\">$fields</form></td></tr></table><input type=\"submit\" value=\"z\"></page>",
    'aligned-fields' => "<page><div style=\"text-align:right;width:100mm;border:solid 1px red\">abc <input type=\"text\"> def<br><select>\n <option value=\"1\">one</option>\n <option value=\"2\">two</option>\n</select> xyz</div><div style=\"text-align:center\">$fields</div></page>",
    'form-in-nobreak' => "<page><nobreak><form>$fields</form></nobreak></page>",
    'select-at-the-end-of-line' => "<page><div style=\"text-align:right;width:51mm\"><input type=\"text\" style=\"width:50mm\"><select>\n <option value=\"1\">one</option>\n <option value=\"2\">two</option>\n</select></div></page>",
    'option-without-value' => '<page><select><option>one</option><option>two</option><option>three</option></select></page>',
    'empty-textarea' => '<page><textarea name="a"></textarea>after</page>',
    'empty-option' => '<page><select name="a"><option value="1"></option><option value="2">b</option></select>after</page>',
    'html-in-textarea' => '<page><textarea name="a">a<b>b</b>c</textarea>after</page>',
    'input-default-type' => '<page><form><input name="a" value="b"><input name="c" type="TEXT"><select name="d" multiple size="2"><option value="1">x</option></select></form></page>',
];
