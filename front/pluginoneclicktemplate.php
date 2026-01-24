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

include ('../../../inc/includes.php');

// Check rights
$can_view = false;
if (Session::haveRight("profile", UPDATE)) $can_view = true; // Super-Admin usually
// Also check custom rights logic
// For now, allow Profile admins to see this page.

if (!$can_view) {
   Html::displayRightError();
}

Html::header(__('OneClick Templates', 'oneclick'), $_SERVER['PHP_SELF'], "admin", "oneclick", "template");

$params = [];
// Force Search::show to try adding it too, just in case
if (PluginOneclickTemplate::canCreate()) {
   $params['add'] = true; 
}

// Manual Add Button (Fallback)
if (PluginOneclickTemplate::canCreate()) {
    echo "<div class='firstbloc'>";
    echo "<a class='btn btn-primary' href='" . Toolbox::getItemTypeFormURL('PluginOneclickTemplate') . "'>";
    echo "<i class='ti ti-plus'></i> " . __('Add Template', 'oneclick');
    echo "</a>";
    echo "</div>";
}

Search::show('PluginOneclickTemplate', $params);

Html::footer();
