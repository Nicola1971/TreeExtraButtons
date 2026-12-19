# TreeExtraButtons (Evolution CMS 3.5.x)

Reintroduces the three buttons that used to live in the resource tree toolbar:

| Button | Icon (Tabler) | Opens | Permission |
|---|---|---|---|
| Manage Images | `camera` | File browser, `type=images` | `use_browser` + `assets_images` |
| Manage Files | `files` | File browser, `type=files` | `use_browser` + `assets_files` |
| Manage Elements | `layout-grid` | `index.php?a=76` | any of `edit_template`, `edit_snippet`, `edit_chunk`, `edit_plugin` |

Built for the 3.5 tree: Tabler SVG icons via `svg()`, the same `treeButton` markup as the core buttons, `evo.tabs()` / `evo.openWindow()`. On versions older than 3.5.0 the plugin does nothing.

## Installation

1. Copy `assets/plugins/treeextrabuttons/` to your site.
2. Create a plugin named **TreeExtraButtons** with this code:
   ```php
   require EVO_BASE_PATH . 'assets/plugins/treeextrabuttons/plugin.treeextrabuttons.php';
   ```
3. Event: **OnManagerTreePrerender**.
4. Paste into the Configuration tab:
   ```
   &buttons=Buttons to show;checkbox;Manage Images==images||Manage Files==files||Manage Elements==elements;images,files,elements &openIn=Open in;list;main,window;main &position=Position;list;before_trash,after_sort,end;before_trash &iconImages=Images icon (Tabler name);text;camera &iconFiles=Files icon (Tabler name);text;files &iconElements=Elements icon (Tabler name);text;layout-grid
   ```
   (or install from `install/assets/plugins/TreeExtraButtons.tpl` with Extras / the installer).

## Options

- **buttons**: which buttons to show (checkboxes).
- **openIn**: `main` = a tab (with global tabs) or the main frame; `window` = popup/EVO modal. Shift-click always opens a new window, as in the core.
- **position**: `before_trash` (classic position), `after_sort`, `end`.
- **icon\***: any Tabler icon name (without `tabler-`), e.g. `photo`, `folder`, `apps`.
