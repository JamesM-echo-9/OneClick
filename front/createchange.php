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

global $CFG_GLPI;

if (!isset($_POST['template_id'])) {
    Html::back();
}

$template_id = $_POST['template_id'];
$template = new PluginOneclickChangeTemplate();

if (!$template->getFromDB($template_id)) {
    Session::addMessageAfterRedirect(__('Template not found', 'oneclick'), false, ERROR);
    Html::back();
}

// Decode template content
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

// Set default status if not specified (ACCEPTED for standard changes - v1.1.1)
if (!isset($changeData['status'])) {
    $changeData['status'] = Change::ACCEPTED;
}

// Handle duration / actiontime
if (isset($changeData['actiontime']) && $changeData['actiontime'] > 0) {
    // GLPI 'actiontime' field is in seconds.
    // Our template stores it in minutes from Dropdown::showNumber
    $changeData['actiontime'] = $changeData['actiontime'] * 60;
}

// Add change
$change = new Change();
$newID = $change->add($changeData);

if ($newID) {
    Session::addMessageAfterRedirect(__('Change created successfully', 'oneclick'), true);
    Html::redirect(Change::getFormURLWithID($newID));
} else {
    Session::addMessageAfterRedirect(__('Error creating change', 'oneclick'), false, ERROR);
    Html::back();
}
