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

// Check rights
$can_view = false;
if (Session::haveRight("profile", UPDATE) || PluginOneclickTemplate::hasRight(2))
    $can_view = true;

if (!$can_view) {
    Html::displayRightError();
}

Html::header(__('OneClick Admin', 'oneclick'), $_SERVER['PHP_SELF'], "admin", "oneclick", "template");

$active_tab = $_GET['tab'] ?? 'tickets';

// CSS for Admin Tabs
echo "<style>
.oneclick-tabs {
    display: flex;
    justify-content: center;
    margin-bottom: 20px;
    border-bottom: 2px solid #e0e0e0;
}
.oneclick-tab {
    padding: 10px 30px;
    cursor: pointer;
    font-weight: bold;
    color: #666;
    border-bottom: 3px solid transparent;
    transition: all 0.3s;
    text-decoration: none;
}
.oneclick-tab.active {
    color: #007bff;
    border-bottom-color: #007bff;
}
.oneclick-tab:hover {
    color: #0056b3;
}
</style>";

echo "<div class='oneclick-tabs'>";
echo "<a href='pluginoneclicktemplate.php?tab=tickets' class='oneclick-tab " . ($active_tab == 'tickets' ? 'active' : '') . "'>" . __('Ticket Templates', 'oneclick') . "</a>";
echo "<a href='pluginoneclicktemplate.php?tab=changes' class='oneclick-tab " . ($active_tab == 'changes' ? 'active' : '') . "'>" . __('Change Templates', 'oneclick') . "</a>";
echo "</div>";

if ($active_tab == 'tickets') {
    $itemtype = 'PluginOneclickTemplate';
} else {
    $itemtype = 'PluginOneclickChangeTemplate';
}

if ($itemtype::canCreate()) {
    echo "<div class='firstbloc'>";
    echo "<a class='btn btn-primary' href='" . Toolbox::getItemTypeFormURL($itemtype) . "'>";
    echo "<i class='ti ti-plus'></i> " . __('Add Template', 'oneclick');
    echo "</a>";
    echo "</div>";
}

Search::show($itemtype);

Html::footer();
