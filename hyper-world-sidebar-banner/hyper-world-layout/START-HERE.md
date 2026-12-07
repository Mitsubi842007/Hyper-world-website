# Hyper World — simpler version

This version follows your original code structure and naming.
It keeps the sidebar, top bar and static three-character banner.

## Add it to your website

1. Keep a backup of your current files.
2. Replace `homepage.php`, `settings.css` and `javascript.js` with these versions.
   Replace the old CSS instead of pasting this underneath it.
3. Put the included `images` folder beside `homepage.php`.
   If you already have that folder, add the three PNGs and keep your other images.
4. Open `homepage.php` using your existing Docker setup.
5. Use Ctrl+F5 if your browser still shows the old design.

## What is similar to your old code?

- The same three filenames.
- `.sidebar`, `.sidebar.active`, `.logo-content`, `.logo`, `.logo-name`,
  `.navList`, `.links_name`, `.social-boxes`, `.home_content` and `.top-bar`.
- The same Boxicons stylesheet and original social links.
- `menuButton.onclick = function () { ... }` to change the sidebar.
- The `active` class still means the sidebar is CLOSED.
- The sidebar starts closed, just like your old page.

## What was simplified?

The CSS uses ordinary colour values, simple selectors, Flexbox and positioning.
Each CSS setting is on its own line. More lines make it easier to read; they do
not necessarily mean the code is more complicated.
The custom SVG icon definitions, CSS variables, extra background decorations
and separate mobile menu controls have been removed.

The menu button is a real `<button>` so it also works with the keyboard.
The small `aria-expanded` update tells screen readers whether it is open.
On a phone, the expanded menu covers part of the page; press the menu button
again to close it.

## Learn in this order

1. `homepage.php`: find the comments SIDEBAR, PAGE and BANNER.
2. `settings.css`: read BASIC SETTINGS and SIDEBAR first.
3. Read PAGE to see how `margin-left` makes room for the sidebar.
4. Read BANNER and CHARACTERS to see how the images are placed.
5. Read `javascript.js`: it is only a menu click handler.

`position: relative` on the banner lets its images be placed inside it.
`position: absolute` lets you move an image with `top`, `left` and `right`.
`width` changes its size. `z-index` decides which image is in front.
`overflow: hidden` hides the part of an image outside the banner.

To change the purple colour, search for `#c19cf4` in the CSS.
To change a character, change its `src` filename in the HTML.
To make Mitsubi bigger, change `width: 70%` inside `.character-middle`.

## What works now?

Home, the sidebar toggle and your social links. The character images are fixed.
Other menu buttons are disabled placeholders. There is no character rotation,
CRUD, database connection, search function or statistics yet.
The icons need an internet connection because they use your existing Boxicons CDN.

HTML structure, image paths and JavaScript syntax were checked. A live visual
browser preview was unavailable in this environment.
