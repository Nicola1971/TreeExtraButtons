# TreeExtraButtons (Evolution CMS 3.5.x)

Reintroduces the three buttons that used to live in the resource tree toolbar:

**more info and instructions:** https://www.tattoocms.it/extras/plugins/treeextrabuttons.html

| Button | Icon (Tabler) | Opens | Permission |
|---|---|---|---|
| Manage Images | `camera` | File browser, `type=images` | `use_browser` + `assets_images` |
| Manage Files | `files` | File browser, `type=files` | `use_browser` + `assets_files` |
| Manage Elements | `layout-grid` | `index.php?a=76` | any of `edit_template`, `edit_snippet`, `edit_chunk`, `edit_plugin` |

Built for the 3.5 tree: Tabler SVG icons via `svg()`, the same `treeButton` markup as the core buttons, `evo.tabs()` / `evo.openWindow()`. On versions older than 3.5.0 the plugin does nothing.

## Installation
Install the zip with the Extras module. The plugin is created with its events and configuration.

## Options

- **buttons**: which buttons to show (checkboxes).
- **openIn**: `main` = a tab (with global tabs) or the main frame; `window` = popup/EVO modal. Shift-click always opens a new window, as in the core.
- **position**: `before_trash` (classic position), `after_sort`, `end`.
- **icon\***: any Tabler icon name (without `tabler-`), e.g. `photo`, `folder`, `apps`.
