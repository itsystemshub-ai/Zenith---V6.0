
import re
import os

legacy_index_path = r"c:/Users/ET/Documents/GitHub/saveweb2zip-com-rytdv-com-ve/_legacy_site/tweXP1nMnjmW.ve/wp/index.html"
layout_dest_path = r"c:/Users/ET/Documents/GitHub/saveweb2zip-com-rytdv-com-ve/resources/views/layouts/app.blade.php"
home_dest_path = r"c:/Users/ET/Documents/GitHub/saveweb2zip-com-rytdv-com-ve/resources/views/home.blade.php"

with open(legacy_index_path, 'r', encoding='utf-8') as f:
    content = f.read()

# Replacements for paths
# 1. wp-content in current dir
content = content.replace('href="wp-content/', 'href="{{ asset(\'wp-content/')
content = content.replace('src="wp-content/', 'src="{{ asset(\'wp-content/')

# 2. wp-content in ../../meQFT4sZ0dsQ.com/nabWlh7kMN63.ve/wp/wp-content/
# Note: The pattern in the HTML (from what I saw) is ../../meQFT4sZ0dsQ.com/nabWlh7kMN63.ve/wp/wp-content/
# But I moved this to public/wp-content.
content = content.replace('../../meQFT4sZ0dsQ.com/nabWlh7kMN63.ve/wp/wp-content/', '{{ asset(\'wp-content/')

# 3. wp-includes in ../../7sUoisp5nXVv.com/c/P2oVGl5W1XyG.2/wp-includes/ (example)
# I moved 7sUoisp5nXVv.com to public/assets/vendor/7sUoisp5nXVv.com
content = content.replace('../../7sUoisp5nXVv.com/', '{{ asset(\'assets/vendor/7sUoisp5nXVv.com/')
content = content.replace('../../0KKnXxKbUU7I.com/', '{{ asset(\'assets/vendor/0KKnXxKbUU7I.com/')
content = content.replace('../../Jlnnh1spVTvz.com/', '{{ asset(\'assets/vendor/Jlnnh1spVTvz.com/')
content = content.replace('../../PgBAX1Z8uBga.com/', '{{ asset(\'assets/vendor/PgBAX1Z8uBga.com/')
content = content.replace('../../SQUT0a3FeEd2.com/', '{{ asset(\'assets/vendor/SQUT0a3FeEd2.com/')
content = content.replace('../../meQFT4sZ0dsQ.com/', '{{ asset(\'assets/vendor/meQFT4sZ0dsQ.com/') # Catch any other refs

# 4. Local site links
content = content.replace('https://tweXP1nMnjmW.ve/wp/', '{{ url(\'/\') }}/')
content = content.replace('https://tweXP1nMnjmW.ve/wp"', '{{ url(\'/\') }}"') # Exact match without trailing slash

# 5. Fix CSS/JS closing braces for asset()
# The replacements above open {{ asset('... .
# I need to close them. 
# However, simpler to replace the exact prefix strings.
# The issue is that I replaced the start of the string, but I didn't add the closing ')}.
# Since I replaced `href="prefix` with `href="{{ asset('prefix`, I need to find where the quote ends?
# No, that's hard with just replace.
# Better strategy: Use regex or replace commonly used extensions if paths are predictable.
# Actually, the file paths end with .css", .js", .png", etc.

# Let's adjust the replacement strategy.
# I will use a regex to replace the attributes.

def replace_asset_path(match):
    attr = match.group(1) # href or src
    path = match.group(2)
    quote = match.group(3)
    
    new_path = path
    
    # Logic to map path to new location
    if path.startswith('wp-content/'):
         new_path = "{{ asset('" + path + "') }}"
    elif 'wp-content/' in path:
        # handle ../../.../wp-content/
        if '/wp-content/' in path:
             parts = path.split('/wp-content/')
             new_path = "{{ asset('wp-content/" + parts[1] + "') }}"
    elif '7sUoisp5nXVv.com/' in path:
        new_path = "{{ asset('assets/vendor/7sUoisp5nXVv.com/" + path.split('7sUoisp5nXVv.com/')[1] + "') }}"
    elif '0KKnXxKbUU7I.com/' in path:
        new_path = "{{ asset('assets/vendor/0KKnXxKbUU7I.com/" + path.split('0KKnXxKbUU7I.com/')[1] + "') }}"
    elif 'Jlnnh1spVTvz.com/' in path:
        new_path = "{{ asset('assets/vendor/Jlnnh1spVTvz.com/" + path.split('Jlnnh1spVTvz.com/')[1] + "') }}"
    elif 'PgBAX1Z8uBga.com/' in path:
        new_path = "{{ asset('assets/vendor/PgBAX1Z8uBga.com/" + path.split('PgBAX1Z8uBga.com/')[1] + "') }}"
    elif 'SQUT0a3FeEd2.com/' in path:
        new_path = "{{ asset('assets/vendor/SQUT0a3FeEd2.com/" + path.split('SQUT0a3FeEd2.com/')[1] + "') }}"
    elif 'meQFT4sZ0dsQ.com/' in path:
         # Fallback for meQFT other than wp-content (if any)
         new_path = "{{ asset('assets/vendor/meQFT4sZ0dsQ.com/" + path.split('meQFT4sZ0dsQ.com/')[1] + "') }}"
    
    return f'{attr}="{new_path}"'


# Regex to find href="..." or src="..."
# We look for relative paths starting with wp-content or ../
regex = r'(href|src)="([^"]*?)(wp-content/|7sUoisp5nXVv\.com/|0KKnXxKbUU7I\.com/|Jlnnh1spVTvz\.com/|PgBAX1Z8uBga\.com/|SQUT0a3FeEd2\.com/|meQFT4sZ0dsQ\.com/)([^"]*)"'

# Simplification: Regex to capture all href/src and then process in function
# Pattern: (href|src)="([^"]+)"
# Only replace if it matches our criteria
def process_match(match):
    attr = match.group(1)
    val = match.group(2)
    
    if val.startswith('https://tweXP1nMnjmW.ve/wp'):
        new_val = val.replace('https://tweXP1nMnjmW.ve/wp', "{{ url('/') }}")
        return f'{attr}="{new_val}"'
    
    if 'wp-content/' in val:
        # Extract part after wp-content
        # Check if it is a local relative or from the weird domains
        # If it starts with wp-content, it's local (relative)
        # If it has ../../.../wp-content, it's the other source
        
        # normalize path separator?
        
        idx = val.find('wp-content/')
        subpath = val[idx:]
        return f'{attr}="{{{{ asset(\'{subpath}\') }}}}"'

    # Check for vendor domains
    vendors = [
        '7sUoisp5nXVv.com',
        '0KKnXxKbUU7I.com',
        'Jlnnh1spVTvz.com',
        'PgBAX1Z8uBga.com',
        'SQUT0a3FeEd2.com',
        'meQFT4sZ0dsQ.com' # note: meQFT might contain wp-content, handled above if so.
    ]
    
    for vendor in vendors:
        if vendor in val:
            # We assume the user wants to map ../../VENDOR/... to assets/vendor/VENDOR/...
            # We need to find where VENDOR starts
            idx = val.find(vendor)
            subpath = val[idx:]
            return f'{attr}="{{{{ asset(\'assets/vendor/{subpath}\') }}}}"'
            
    return match.group(0)

new_content = re.sub(r'(href|src)="([^"]+)"', process_match, content)

# Split into Layout and Home
# Header ends at <div class="main-area"> -> line 762 approx
# Footer starts at </div> <!-- end main-area --> -> line 1166 approx

split_start_marker = '<div class="main-area">'
split_end_marker = '</div> <!-- end main-area -->'

if split_start_marker in new_content and split_end_marker in new_content:
    parts = new_content.split(split_start_marker)
    header_part = parts[0] + split_start_marker
    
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

    # ensure directories exist
    os.makedirs(os.path.dirname(layout_dest_path), exist_ok=True)
    os.makedirs(os.path.dirname(home_dest_path), exist_ok=True)
    
    with open(layout_dest_path, 'w', encoding='utf-8') as f:
        f.write(layout_content)
        
    with open(home_dest_path, 'w', encoding='utf-8') as f:
        f.write(home_content)
        
    print("Files created successfully.")

else:
    print("Could not find split markers.")
