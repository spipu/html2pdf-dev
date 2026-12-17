#!/usr/bin/env python3
"""List the examples and the comparison cases changed by a fix that is tried on a copy of the library.

html2pdf/ is not modified, and no container is needed:
    cp -r html2pdf .tmp.claude/try              # then change .tmp.claude/try/src
    tools/measure-impact.py .tmp.claude/try

example09 is ignored: it needs the web server of the container.
"""

import glob
import os
import sys
import tempfile

import common

IGNORED_EXAMPLES = ['example09']


def generate(library, target):
    os.makedirs(target)
    common.run_php(common.ROOT + '/scripts/comparison/build.php', library, target, check=True)

    for example in sorted(glob.glob(library + '/examples/*.php')):
        name = os.path.splitext(os.path.basename(example))[0]
        if name in IGNORED_EXAMPLES:
            continue

        # the copy is in the same folder, to keep the relative paths of the example
        copy = f'{library}/examples/.measure-impact.php'
        try:
            common.run_php(
                common.ROOT + '/scripts/include/prepare-example.php', example, copy, '2027-07-14 12:45:30', '42', check=True
            )
            with open(f'{target}/{name}.pdf', 'wb') as file:
                common.run_php(
                    '-d', 'error_reporting=0', '-d', 'date.timezone=Europe/Paris', copy, cwd=library + '/examples', stdout=file
                )
        finally:
            if os.path.exists(copy):
                os.remove(copy)


def get_signature(path):
    result = common.run_php(common.ROOT + '/scripts/include/signature.php', path, check=True, capture_output=True, text=True)
    return result.stdout.split()[0]


def describe_change(old, new, folder):
    if not (old.endswith('.pdf') and os.path.exists(old) and os.path.exists(new)):
        return 'an error appears, disappears, or is different'

    old_pages = common.read_pages(old, 75, folder)
    new_pages = common.read_pages(new, 75, folder)
    changed = common.get_changed_pages(old_pages, new_pages)
    if not changed:
        return 'same display'

    result = 'changed pages: ' + ', '.join(str(number) for number in changed)
    if len(old_pages) != len(new_pages):
        result += f' ({len(old_pages)} pages before, {len(new_pages)} after)'

    return result


def main():
    if len(sys.argv) != 2:
        sys.exit(__doc__)

    library = os.path.abspath(sys.argv[1])
    if not os.path.exists(library + '/vendor/autoload.php'):
        sys.exit(f'ERROR - {library} is not a library with its vendor folder')

    with tempfile.TemporaryDirectory(dir=common.ROOT + '/.tmp.claude') as folder:
        generate(common.LIBRARY, folder + '/old')
        generate(library, folder + '/new')

        names = sorted(set(os.listdir(folder + '/old')) | set(os.listdir(folder + '/new')))
        nb_changes = 0
        for name in names:
            old = f'{folder}/old/{name}'
            new = f'{folder}/new/{name}'
            if os.path.exists(old) and os.path.exists(new) and (get_signature(old) == get_signature(new)):
                continue
            nb_changes += 1
            print(f' - {name}: {describe_change(old, new, folder)}')

    print(f'{nb_changes} different files / {len(names)}')


main()
