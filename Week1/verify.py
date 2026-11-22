import html.parser
import os
import re

html_path = os.path.join('Workshop', 'index.html')
css_path = os.path.join('Workshop', 'style.css')

print(f'HTML file size: {os.path.getsize(html_path)} bytes')
print(f'CSS file size: {os.path.getsize(css_path)} bytes')

with open(html_path, 'r', encoding='utf-8') as f:
    html_content = f.read()

with open(css_path, 'r', encoding='utf-8') as f:
    css_content = f.read()

# Verify all referenced media files
pattern = re.compile(r'(?:src|poster|href)=["\']([^"\']+\.(?:svg|mp4|mp3|wav|png|jpg))["\']')
matches = set(pattern.findall(html_content))
print('\nReferenced media files:')
all_found = True
for m in sorted(matches):
    p = os.path.join('Workshop', m)
    exists = os.path.exists(p)
    status = 'OK' if exists else 'MISSING'
    if not exists:
        all_found = False
    print(f'  [{status}] {m}')

# Verify semantic HTML tags
semantic_tags = ['header', 'nav', 'main', 'section', 'article', 'aside', 'footer', 'figure', 'figcaption', 'video', 'audio']
print('\nSemantic HTML Tags:')
all_tags_found = True
for tag in semantic_tags:
    found = bool(re.search(rf'<{tag}\b', html_content))
    if not found:
        all_tags_found = False
    print(f'  [{"FOUND" if found else "NOT FOUND"}] <{tag}>')

# Verify CSS properties
css_properties = [
    'flex-direction',
    'justify-content',
    'align-items',
    'gap',
    'flex-wrap',
    'grid-template-columns',
    'grid-column',
    '@media'
]
print('\nCSS Requirements:')
all_props_found = True
for prop in css_properties:
    found = bool(re.search(rf'{re.escape(prop)}', css_content))
    if not found:
        all_props_found = False
    print(f'  [{"FOUND" if found else "NOT FOUND"}] {prop}')

# HTML Parser check for tag matching
class ValidatingParser(html.parser.HTMLParser):
    def __init__(self):
        super().__init__()
        self.stack = []
        self.void_elements = {'area', 'base', 'br', 'col', 'embed', 'hr', 'img', 'input', 'link', 'meta', 'param', 'source', 'track', 'wbr'}
        self.errors = []

    def handle_starttag(self, tag, attrs):
        if tag.lower() not in self.void_elements:
            self.stack.append(tag.lower())

    def handle_endtag(self, tag):
        tag = tag.lower()
        if tag in self.void_elements:
            return
        if not self.stack:
            self.errors.append(f'Unexpected closing tag </{tag}> with empty stack')
        elif self.stack[-1] == tag:
            self.stack.pop()
        else:
            self.errors.append(f'Mismatched closing tag </{tag}>, expected </{self.stack[-1]}>')

parser = ValidatingParser()
parser.feed(html_content)
print(f'\nHTML Structure Validation:')
if not parser.errors and not parser.stack:
    print('  [PASSED] Perfect HTML hierarchy, no mismatched tags!')
else:
    print(f'  Errors: {parser.errors}')
    print(f'  Unclosed: {parser.stack}')

print('\nALL CHECKS RESULT:', 'SUCCESS' if (all_found and all_tags_found and all_props_found and not parser.errors) else 'FAILED')

