//<?php
/**
 * TreeExtraButtons
 *
 * Reintroduces the Images, Files and Elements buttons in the resource tree toolbar (Evolution CMS 3.5.x)
 *
 * @category    plugin
 * @version     1.0.0
 * @license     http://www.gnu.org/copyleft/gpl.html GNU Public License (GPL)
 * @author      Nicola Lambathakis
 * @internal    @events OnManagerTreePrerender
 * @internal    @modx_category Manager and Admin
 * @internal    @properties &buttons=Buttons to show;checkbox;Manage Images==images||Manage Files==files||Manage Elements==elements;images,files,elements &openIn=Open in;list;main,window;main &position=Position;list;before_trash,after_sort,end;before_trash &iconImages=Images icon (Tabler name);text;camera &iconFiles=Files icon (Tabler name);text;files &iconElements=Elements icon (Tabler name);text;layout-grid
 * @internal    @installset base
 * @internal    @disabled 0
 */

require EVO_BASE_PATH . 'assets/plugins/treeextrabuttons/plugin.treeextrabuttons.php';
