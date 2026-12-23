# lsp_wp_theme
Wordpress theme for the Latham's Snipe Project

## Styles

Install dependencies with `npm install`, then run `npm run build` to generate
`dist/main.css` and the Font Awesome webfonts in `webfonts/`. Use `npm run watch`
while editing the theme. Tailwind compiles the native CSS in `src/css/` and
scans the PHP templates for utility classes; no JavaScript bundle is needed.

Deploy the generated stylesheet and `webfonts/` alongside the theme. The mobile
menu's small script is served directly from `src/js/menu.js`.
