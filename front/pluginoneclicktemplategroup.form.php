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

$templategroup = new PluginOneclickTemplateGroup();

if (isset($_POST["add"])) {
    try {
        $templategroup->check(-1, CREATE, $_POST);
        $templategroup->add($_POST);
        
        if (isset($_POST['plugin_oneclick_templates_id'])) {
            Html::redirect(Toolbox::getItemTypeFormURL('PluginOneclickTemplate') . "?id=" . $_POST['plugin_oneclick_templates_id'] . "&forcetab=PluginOneclickTemplateGroup$1");
        }
    } catch (Exception $e) {
        // ... (Exception handling remains the same, assuming it's closed below)
        Html::header(__('Error'), $_SERVER['PHP_SELF']);
        echo "<div class='spaced'>";
        echo "<h3>Error Details:</h3>";
        echo "<pre>" . $e->getMessage() . "\n" . $e->getTraceAsString() . "</pre>";
        echo "</div>";
        Html::footer();
        die();
    }
    Html::back();
} else if (isset($_POST["purge"])) {
    $templategroup->check($_POST["id"], PURGE);
    $templategroup->delete($_POST);
    Html::back();
}

Html::back();
