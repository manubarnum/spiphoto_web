=== SPIPHOTO FSE ===
Contributors: spiphoto
Requires at least: 6.5
Tested up to: 7.1
Requires PHP: 8.1
Stable tag: 1.8.2
License: GNU General Public License v2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Block theme for photography and community websites: dark mode by default, magazine home page, post text and gallery side by side.

== Description ==

SPIPHOTO FSE is a block theme (Full Site Editing) born for SPIPHOTO, the photo club of Gournay-en-Bray, France. It is built for sites where photos come first: clubs, associations, photographers.

* Dark mode by default, with a Day / Night button; the choice is remembered in the browser.
* Home page: the latest post across the full width, then a grid of cards; sticky posts in the right column.
* Post template: text on the left, galleries on the right (core Gallery or Meow Gallery blocks), with synchronized scrolling. A post without a gallery is shown on one column.
* Search ideas under the search field and on the results page.
* Locally hosted fonts (no call to Google Fonts), vanilla JavaScript without dependencies.
* Members menu shown to logged-in users.
* Block styles and patterns for pages and posts.
* Translation ready; French translation included.

Site-specific texts (footer presentation, founding year, photo license notice, search ideas) are set in Settings → General, section "SPIPHOTO FSE theme". Each value also goes through a `spiphoto_fse_*` filter, so a plugin can provide them.

Recommended plugin: [Planche Contact](https://github.com/manubarnum/planche-contact), which shows the members' websites in the header and the partners' logos in the footer. Without it, these two areas are hidden.

Development and documentation (in French): https://github.com/manubarnum/spiphoto_web

== Installation ==

1. In your admin, go to Appearance → Themes → Add New → Upload Theme, and upload the theme zip file.
2. Activate the theme.
3. Fill in Settings → General, section "SPIPHOTO FSE theme", then customize the site in Appearance → Editor.

The theme creates three Navigation menus if they do not exist (main menu, members menu, categories); edit them in Appearance → Editor → Navigation.

== Frequently Asked Questions ==

= How do I show the galleries of a post beside its text? =

Nothing to do: the post template takes the Gallery blocks of the post out of its text and shows them in the right column.

= Does the theme add structured data or security headers? =

No. These belong to plugins (SEO, security), as the WordPress theme guidelines require.

== Changelog ==

= 1.8.2 =
* Footer partners: the slideshow replaces the grid at 600px and below only.

= 1.8.1 =
* Footer partners: slideshow instead of the grid on small screens (Planche Contact).

= 1.8.0 =
* The post gallery and the search ideas are now Group blocks completed at render time (no custom block in the theme).
* Emoji, oEmbed, wlwmanifest and RSD removals, security headers and Article structured data removed: they belong to plugins.
* readme.txt added; theme tags fixed.

= 1.7.0 =
* Source texts in English, French translation included.

= 1.6.0 =
* Site-specific texts moved to settings and filters.

The full changelog (in French) is in README.md.

== Copyright ==

SPIPHOTO FSE WordPress Theme, (C) 2026 SPIPHOTO
SPIPHOTO FSE is distributed under the terms of the GNU GPL v2 or later.

This program is free software: you can redistribute it and/or modify
it under the terms of the GNU General Public License as published by
the Free Software Foundation, either version 2 of the License, or
(at your option) any later version.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
GNU General Public License for more details.

== Resources ==

Playfair Display
Copyright 2017 The Playfair Display Project Authors (https://github.com/clauseggers/Playfair-Display)
License: SIL Open Font License, Version 1.1 (assets/fonts/OFL-playfair-display.txt)

Source Serif 4
Copyright 2014 The Source Serif 4 Project Authors (https://github.com/adobe-fonts/source-serif)
License: SIL Open Font License, Version 1.1 (assets/fonts/OFL-source-serif-4.txt)

DM Sans
Copyright 2014 The DM Sans Project Authors (https://github.com/googlefonts/dm-fonts)
License: SIL Open Font License, Version 1.1 (assets/fonts/OFL-dm-sans.txt)

Photos in screenshot.jpg
License: CC0 (public domain), WordPress Photo Directory
https://wordpress.org/photos/?p=218975
https://wordpress.org/photos/?p=134430
https://wordpress.org/photos/?p=251568
https://wordpress.org/photos/?p=239782
https://wordpress.org/photos/?p=259510
https://wordpress.org/photos/?p=263132
https://wordpress.org/photos/?p=253454
https://wordpress.org/photos/?p=265744
https://wordpress.org/photos/?p=257190
https://wordpress.org/photos/?p=255457
https://wordpress.org/photos/?p=262447
