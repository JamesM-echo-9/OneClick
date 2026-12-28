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

$template_group = new PluginOneclickChangeTemplateGroup();

if (isset($_POST["add"])) {
    $template_group->check(-1, CREATE, $_POST);
    if ($template_group->add($_POST)) {
        Html::back();
    }
}

if (isset($_POST["delete"]) || isset($_POST["purge"])) {
    $id = (int) ($_POST["id"] ?? 0);
    $template_group->check($id, isset($_POST["purge"]) ? PURGE : DELETE);
    $template_group->delete($_POST, isset($_POST["purge"]) ? 1 : 0);
    Html::back();
}

Html::back();
