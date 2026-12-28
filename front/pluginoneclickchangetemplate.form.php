<?php

/**
 * -------------------------------------------------------------------------
 * OneClick plugin for GLPI
 * -------------------------------------------------------------------------
 *
 * LICENSE
 *
 * This file is part of OneClick.
 *
 * OneClick is free software; you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation; either version 3 of the License, or
 * (at your option) any later version.
 *
 * OneClick is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with OneClick. If not, see <http://www.gnu.org/licenses/>. *
 * Support and updates are available for you via a subscription with Echo-9 - contactus@echo-9.org
 * -------------------------------------------------------------------------
 * @copyright Copyright (C) 2025-2026 by Echo-9.
 * @license   GPLv3 https://www.gnu.org/licenses/gpl-3.0.html
 * @link   https://www.echo-9.org
 * -------------------------------------------------------------------------
 */

include('../../../inc/includes.php');

Session::checkLoginUser();

if (!PluginOneclickTemplate::canAdminister()) {
    throw new \Glpi\Exception\Http\AccessDeniedHttpException();
}

$template = new PluginOneclickChangeTemplate();

// Save POST data to session for persistence across AJAX tab reloads
if (isset($_POST['entities_id']) && !isset($_POST['add']) && !isset($_POST['update'])) {
    PluginOneclickView::rememberFormDump('plugin_oneclick_change_dump', (int) ($_POST['id'] ?? 0), $_POST);
}

if (isset($_POST["add"])) {
    $template->check(-1, CREATE, $_POST);
    if ($template->add($_POST)) {
        PluginOneclickView::forgetFormDump('plugin_oneclick_change_dump');
    }
    Html::redirect($template->getSearchURL());
} elseif (isset($_POST["update"])) {
    $template->check($_POST["id"], UPDATE);
    if ($template->update($_POST)) {
        PluginOneclickView::forgetFormDump('plugin_oneclick_change_dump');
    }
    Html::back();
} elseif (isset($_POST["purge"])) {
    $template->check($_POST["id"], PURGE);
    $template->delete($_POST, 1);
    PluginOneclickView::forgetFormDump('plugin_oneclick_change_dump');
    Html::redirect($template->getSearchURL());
} else {
    $formId = (int) ($_POST['id'] ?? $_GET['id'] ?? 0);
    PluginOneclickView::pruneFormDump('plugin_oneclick_change_dump', $formId);
    Html::header(
        __('OneClick Change Templates', 'oneclick'),
        $_SERVER['PHP_SELF'],
        'admin',
        'PluginOneclickTemplate'
    );
    $template->display(['id' => $_POST["id"] ?? $_GET["id"] ?? 0]);
    Html::footer();
}
