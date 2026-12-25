"""
Adds the SEO blog posts in this folder to the site's SQLite database (table `blog`).
Run from the website root:  python3 app/Database/Seeds/blog/insert_blog_posts.py
A post whose slug already exists is updated, not duplicated.
"""
import glob, os, re, sqlite3, sys, datetime

root = os.path.dirname(os.path.dirname(os.path.dirname(os.path.dirname(os.path.dirname(os.path.abspath(__file__))))))
db = sys.argv[1] if len(sys.argv) > 1 else os.path.join(root, 'writable', 'database.sqlite')
con = sqlite3.connect(db)
here = os.path.dirname(os.path.abspath(__file__))
base = datetime.datetime(2026, 12, 9, 10, 0, 0)

for i, path in enumerate(sorted(glob.glob(os.path.join(here, '*.html')))):
    text = open(path, encoding='utf-8').read()
    head = re.match(r'<!--(.*?)-->', text, re.S).group(1)
    meta = dict((k.strip(), v.strip()) for k, v in (l.split(':', 1) for l in head.strip().splitlines() if ':' in l))
    body = text[text.index('-->') + 3:].strip()
    ts = (base - datetime.timedelta(days=(7 - i) * 2)).strftime('%Y-%m-%d %H:%M:%S')
    date = (base - datetime.timedelta(days=(7 - i) * 2)).strftime('%b %d, %Y')
    row = dict(author='Kukumuki Business Consulting Team', main_title=meta['title'], title=meta['title'], slug=meta['slug'],
               meta_title=meta['meta_title'], meta_desc=meta['meta_desc'], time=meta['time'], description=body,
               date=date, tags=meta['tags'], image='', timestamp=ts)
    cur = con.execute('SELECT b_id FROM blog WHERE slug = ?', (meta['slug'],)).fetchone()
    if cur:
        con.execute('UPDATE blog SET ' + ', '.join(k + ' = ?' for k in row) + ' WHERE b_id = ?', list(row.values()) + [cur[0]])
        print('updated', meta['slug'])
    else:
        con.execute('INSERT INTO blog (views, ' + ', '.join(row) + ') VALUES (0, ' + ', '.join('?' * len(row)) + ')', list(row.values()))
        print('added  ', meta['slug'])
con.commit()
