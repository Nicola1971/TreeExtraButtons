<?php
/**
 * TreeExtraButtons for Evolution CMS 3.5.x
 *
 * Reintroduces the "Manage images", "Manage files" and "Manage elements"
 * buttons in the toolbar of the resource tree, in the 3.5 style
 * (Tabler SVG icons, evo.tabs / evo.openWindow).
 *
 * Event: OnManagerTreePrerender
 *
 * @author  Nicola Lambathakis
 * @license GPL
 */

if (!defined('IN_MANAGER_MODE') || IN_MANAGER_MODE !== true) {
    return;
}

$evo = evo();
if ($evo->event->name !== 'OnManagerTreePrerender') {
    return;
}

// 3.5.x only: the tree toolbar uses Tabler SVG icons through the svg() helper.
$evoVersion = (string)$evo->getVersionData('version');
if (version_compare($evoVersion, '3.5.0', '<') || !function_exists('svg')) {
    return;
}

/* ---------------------------------------------------------------------------
 * Configuration
 * ------------------------------------------------------------------------- */
$buttonsParam = isset($buttons) ? (string)$buttons : 'images,files,elements';
$selected = array_filter(array_map('trim', explode(',', $buttonsParam)));

$openIn   = (isset($openIn) && $openIn === 'window') ? 'window' : 'main';
$position = (isset($position) && in_array($position, ['before_trash', 'after_sort', 'end'], true))
    ? $position
    : 'before_trash';

$iconImages   = !empty($iconImages)   ? trim($iconImages)   : 'camera';
$iconFiles    = !empty($iconFiles)    ? trim($iconFiles)    : 'files';
$iconElements = !empty($iconElements) ? trim($iconElements) : 'layout-grid';

$tbLang = static function ($key, $fallback) {
    $value = ManagerTheme::getLexicon($key);
    return ($value === '' || $value === null || $value === $key) ? $fallback : $value;
};

$tbIcon = static function ($name, $fallbackClass) {
    $name = preg_replace('/[^a-z0-9\-]/', '', strtolower((string)$name));
    try {
        return svg('tabler-' . $name)->toHtml();
    } catch (\Throwable $ex) {
        return '<i class="' . htmlspecialchars($fallbackClass, ENT_QUOTES) . '"></i>';
    }
};

$browser   = preg_replace('/[^a-z0-9_\-]/i', '', (string)$evo->getConfig('which_browser', 'mcpuk'));
$useBrowser = (bool)$evo->getConfig('use_browser');
$managerUrl = EVO_MANAGER_URL;
$browseUrl  = $managerUrl . 'media/browser/' . $browser . '/browse.php';
$shiftHint  = $tbLang('em_button_shift', '(Shift-click to open multiple windows)');

/* ---------------------------------------------------------------------------
 * Buttons (fixed order: images, files, elements)
 * ------------------------------------------------------------------------- */
$defs = [];

if (in_array('images', $selected, true) && $useBrowser && $evo->hasPermission('assets_images')) {
    $defs[] = [
        'id'    => 'treeMenu_tb_images',
        'title' => $tbLang('images_management', 'Manage Images'),
        'icon'  => $tbIcon($iconImages, 'fa fa-camera'),
        'url'   => $browseUrl . '?filemanager=media/browser/' . $browser . '/browse.php&type=images',
        'wurl'  => $browseUrl . '?&type=images',
    ];
}

if (in_array('files', $selected, true) && $useBrowser && $evo->hasPermission('assets_files')) {
    $defs[] = [
        'id'    => 'treeMenu_tb_files',
        'title' => $tbLang('files_management', 'Manage Files'),
        'icon'  => $tbIcon($iconFiles, 'fa fa-files-o'),
        'url'   => $browseUrl . '?filemanager=media/browser/' . $browser . '/browse.php&type=files',
        'wurl'  => $browseUrl . '?&type=files',
    ];
}

if (in_array('elements', $selected, true) && (
        $evo->hasPermission('edit_template') || $evo->hasPermission('edit_snippet')
        || $evo->hasPermission('edit_chunk') || $evo->hasPermission('edit_plugin')
    )) {
    $defs[] = [
        'id'    => 'treeMenu_tb_elements',
        'title' => $tbLang('element_management', 'Manage Elements'),
        'icon'  => $tbIcon($iconElements, 'fa fa-th'),
        'url'   => $managerUrl . 'index.php?a=76',
        'wurl'  => $managerUrl . 'index.php?a=76',
    ];
}

if (!$defs) {
    return;
}

/* ---------------------------------------------------------------------------
 * Output
 * ------------------------------------------------------------------------- */
$h = static function ($s) {
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
};

$html = '';
foreach ($defs as $d) {
    $html .= '<a class="treeButton treeExtraButton" id="' . $h($d['id']) . '"'
        . ' data-url="' . $h($d['url']) . '"'
        . ' data-wurl="' . $h($d['wurl']) . '"'
        . ' data-title="' . $h($d['title']) . '"'
        . ' title="' . $h($d['title']) . '&#013;' . $h($shiftHint) . '">'
        . $d['icon']
        . '</a>';
}

$jsFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE;
$jsConf = json_encode(['openIn' => $openIn, 'position' => $position], $jsFlags);

$output = <<<HTML
<div id="treeExtraButtonsHolder" style="display:none">{$html}</div>
<script>
(function () {
    var conf = {$jsConf};
    var menu = document.getElementById('treeMenu');
    var holder = document.getElementById('treeExtraButtonsHolder');
    if (!menu || !holder) { return; }

    var ref = null;
    if (conf.position === 'before_trash') {
        ref = document.getElementById('treeMenu_emptytrash');
    } else if (conf.position === 'after_sort') {
        var sort = document.getElementById('treeMenu_sortingindex') || document.getElementById('treeMenu_sortingtree');
        ref = sort ? sort.nextElementSibling : null;
    }

    var buttons = Array.prototype.slice.call(holder.children);
    buttons.forEach(function (btn) {
        menu.insertBefore(btn, ref && ref.parentNode === menu ? ref : null);
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            var title = btn.getAttribute('data-title');
            var api = window.evo || window.modx;
            if (!api) { window.location.href = btn.getAttribute('data-wurl'); return; }
            if (conf.openIn === 'main' && !e.shiftKey) {
                api.tabs({ url: btn.getAttribute('data-url'), title: title });
            } else {
                if (e.shiftKey) {
                    title += ' #' + Math.floor((Math.random() * 999999) + 1);
                }
                api.openWindow({ url: btn.getAttribute('data-wurl'), title: title });
            }
        });
    });
    holder.parentNode.removeChild(holder);
})();
</script>
HTML;

$evo->event->addOutput($output);
