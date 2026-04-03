
import re
import os

legacy_index_path = r"c:/Users/ET/Documents/GitHub/saveweb2zip-com-rytdv-com-ve/_legacy_site/tweXP1nMnjmW.ve/wp/index.html"
layout_dest_path = r"c:/Users/ET/Documents/GitHub/saveweb2zip-com-rytdv-com-ve/resources/views/layouts/app.blade.php"
home_dest_path = r"c:/Users/ET/Documents/GitHub/saveweb2zip-com-rytdv-com-ve/resources/views/home.blade.php"

with open(legacy_index_path, 'r', encoding='utf-8') as f:
    content = f.read()

# Helper function to transform a single URL
def transform_url(url):
    # Handle double URL mess from scraper
    # Pattern: https://tweXP1nMnjmW.ve/wp/https:/tweXP1nMnjmW.ve/wp
    if 'https://tweXP1nMnjmW.ve/wp/https:/tweXP1nMnjmW.ve/wp' in url:
        return url.replace('https://tweXP1nMnjmW.ve/wp/https:/tweXP1nMnjmW.ve/wp', "{{ url('/') }}")

    # Handle absolute local URLs
    if url.startswith('https://tweXP1nMnjmW.ve/wp'):
        return url.replace('https://tweXP1nMnjmW.ve/wp', "{{ url('/') }}")
    
    # Handle relative paths to wp-content (local)
    if 'wp-content/' in url:
        # Check if it is the scraped path
        if '../../meQFT4sZ0dsQ.com/nabWlh7kMN63.ve/wp/wp-content/' in url:
             url = url.replace('../../meQFT4sZ0dsQ.com/nabWlh7kMN63.ve/wp/wp-content/', 'wp-content/')
        elif url.startswith('wp-content/'):
             pass # already relative wp-content/
        elif '../../' in url:
             # Try to clean up relative path if it points to wp-content
             idx = url.find('wp-content/')
             if idx != -1:
                 url = url[idx:]
             
        # Normalize to asset()
        # Find where wp-content starts
        idx = url.find('wp-content/')
        if idx != -1:
             asset_path = url[idx:]
             return f"{{{{ asset('{asset_path}') }}}}"
    
    # Handle vendor domains
    vendors = [
        '7sUoisp5nXVv.com',
        '0KKnXxKbUU7I.com',
        'Jlnnh1spVTvz.com',
        'PgBAX1Z8uBga.com',
        'SQUT0a3FeEd2.com',
        'meQFT4sZ0dsQ.com'
    ]
    
    for vendor in vendors:
        if vendor in url:
            idx = url.find(vendor)
            if idx != -1:
                # We map these to public/assets/vendor/DOMAIN/...
                # The path in HTML is usually ../../DOMAIN/...
                # So we take everything from DOMAIN onwards
                asset_path = 'assets/vendor/' + url[idx:]
                return f"{{{{ asset('{asset_path}') }}}}"

    # Default return original
    return url

def process_attribute_match(match):
    attr = match.group(1)
    # The value group might be group 2 (double quotes) or group 3 (single quotes) regex depending
    val = match.group(2)
    
    if attr == 'srcset':
        # Split by comma, but handle comma in URL if any? (Unlikely in this context)
        parts = val.split(',')
        new_parts = []
        for part in parts:
            part = part.strip()
            # part is "URL SIZE" or just "URL"
            # split by space
            subparts = part.split(' ')
            url = subparts[0]
            size = ' '.join(subparts[1:]) if len(subparts) > 1 else ''
            
            new_url = transform_url(url)
            if size:
                new_parts.append(f"{new_url} {size}")
            else:
                new_parts.append(new_url)
        
        new_val = ', '.join(new_parts)
    else:
        new_val = transform_url(val)
        
    return f'{attr}="{new_val}"'

# Parse all attributes
# Note: HTML might use single quotes, but this file uses double quotes mostly. 
# We'll handle double quotes here.
new_content = re.sub(r'(href|src|srcset)="([^"]*)"', process_attribute_match, content)

# Split logic (same as before)
split_start_marker = '<div class="main-area">'
split_end_marker = '</div> <!-- end main-area -->'

if split_start_marker in new_content and split_end_marker in new_content:
    parts = new_content.split(split_start_marker)
    header_part = parts[0] + '<div class="main-area">' # Keep the opening div in layout
    
    rest = parts[1]
    body_parts = rest.split(split_end_marker)
    body_content = body_parts[0]
    footer_part = split_end_marker + body_parts[1]
    
    layout_content = f"""{header_part}
    @yield('content')
{footer_part}
"""
    
    home_content = f"""@extends('layouts.app')

@section('content')
{body_content}
@endsection
"""

    os.makedirs(os.path.dirname(layout_dest_path), exist_ok=True)
    os.makedirs(os.path.dirname(home_dest_path), exist_ok=True)
    
    with open(layout_dest_path, 'w', encoding='utf-8') as f:
        f.write(layout_content)
        
    with open(home_dest_path, 'w', encoding='utf-8') as f:
        f.write(home_content)
        
    print("Files created successfully.")
else:
    print("Could not find split markers.")
