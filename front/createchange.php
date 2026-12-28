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

if (!PluginOneclickTemplate::canOperate()) {
    throw new \Glpi\Exception\Http\AccessDeniedHttpException();
}

if (!isset($_POST['template_id'])) {
    Html::back();
}

$template_id = (int) $_POST['template_id'];

if (!PluginOneclickChangeTemplate::canCurrentUserUseTemplate($template_id)) {
    Session::addMessageAfterRedirect(
        __('You are not allowed to use this template', 'oneclick'),
        false,
        ERROR
    );
    Html::back();
}

if (!Session::haveRight(Change::$rightname, CREATE)) {
    throw new \Glpi\Exception\Http\AccessDeniedHttpException();
}

$template = new PluginOneclickChangeTemplate();
if (!$template->getFromDB($template_id)) {
    Session::addMessageAfterRedirect(__('Template not found', 'oneclick'), false, ERROR);
    Html::back();
}

$content = $template->fields['content'];
$changeData = json_decode($content, true);

if ($changeData === null || empty($changeData)) {
    Session::addMessageAfterRedirect(__('Invalid template content', 'oneclick'), false, ERROR);
    Html::back();
}

// Use template's entity (or current if not set)
if (!empty($template->fields['entities_id'])) {
    $changeData['entities_id'] = $template->fields['entities_id'];
    $changeData['is_recursive'] = $template->fields['is_recursive'];
} else {
    $changeData['entities_id'] = $_SESSION['glpiactive_entity'];
}

// Set requester to current user
$changeData['_users_id_requester'] = Session::getLoginUserID();

// Default ACCEPTED for standard/quick change logging (product intent).
if (!isset($changeData['status'])) {
    $changeData['status'] = Change::ACCEPTED;
}

// Template stores actiontime in minutes; Change expects seconds.
if (isset($changeData['actiontime']) && $changeData['actiontime'] > 0) {
    $changeData['actiontime'] = $changeData['actiontime'] * 60;
}

$change = new Change();
$newID = $change->add($changeData);

if ($newID) {
    PluginOneclickAudit::logEvent(
        PluginOneclickAudit::ACTION_CHANGE_CREATE,
        $template_id,
        (int) $newID
    );
    Session::addMessageAfterRedirect(__('Change created successfully', 'oneclick'), true);
    Html::redirect(Change::getFormURLWithID($newID));
}

Session::addMessageAfterRedirect(__('Error creating change', 'oneclick'), false, ERROR);
Html::back();
