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

// Check operator rights
if (!Session::haveRight("profile", READ) && !Session::haveRight('plugin_oneclick', READ)) {
    // Fallback if custom right not set yet (temporary)
    // Actually we should rely on Session.
}

Html::header(__('OneClick Dashboard', 'oneclick'), $_SERVER['PHP_SELF'], "helpdesk", "oneclick", "dashboard");

echo "<div class='center'>";
echo "<h2>" . __('Available OneClick Templates', 'oneclick') . "</h2>";

// Get user groups
$groups_ids = array_values($_SESSION['glpigroups']);

if (empty($groups_ids)) {
    echo "<p class='red'>" . __('You do not belong to any group.', 'oneclick') . "</p>";
} else {
    global $DB;

    // CSS and JS for OneClick Dashboard Tabs
    echo "<style>
    .oneclick-tabs {
        display: flex;
        justify-content: center;
        margin-bottom: 20px;
        border-bottom: 2px solid #e0e0e0;
        max-width: 1200px;
        margin: 0 auto 20px auto;
    }
    .oneclick-tab {
        padding: 10px 30px;
        cursor: pointer;
        font-weight: bold;
        color: #666;
        border-bottom: 3px solid transparent;
        transition: all 0.3s;
    }
    .oneclick-tab.active {
        color: #007bff;
        border-bottom-color: #007bff;
    }
    .oneclick-tab-content {
        display: none;
    }
    .oneclick-tab-content.active {
        display: block;
    }
    .oneclick-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
        gap: 20px;
        padding: 20px;
        max-width: 1200px;
        margin: 0 auto;
    }
    .oneclick-card {
        background: #fff;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        padding: 20px;
        text-align: center;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        transition: transform 0.2s, box-shadow 0.2s;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        height: 180px;
    }
    .oneclick-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        border-color: #b0b0b0;
    }
    .oneclick-title {
        font-size: 1.1em;
        font-weight: bold;
        margin-bottom: 15px;
        color: #333;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;  
        overflow: hidden;
        text-overflow: ellipsis;
        line-height: 1.4;
    }
    .oneclick-btn {
        width: 100%;
        margin-top: auto;
    }
    </style>";

    echo "<script>
    function openOneClickTab(tabId) {
        document.querySelectorAll('.oneclick-tab').forEach(t => t.classList.remove('active'));
        document.querySelectorAll('.oneclick-tab-content').forEach(c => c.classList.remove('active'));
        document.getElementById(tabId + '-tab').classList.add('active');
        document.getElementById(tabId + '-content').classList.add('active');
        localStorage.setItem('oneclick_active_tab', tabId);
    }
    window.onload = function() {
        let activeTab = localStorage.getItem('oneclick_active_tab') || 'tickets';
        openOneClickTab(activeTab);
    };
    </script>";

    // Tab Headers
    echo "<div class='oneclick-tabs'>";
    echo "<div class='oneclick-tab' id='tickets-tab' onclick=\"openOneClickTab('tickets')\">" . __('Ticket Templates', 'oneclick') . "</div>";
    echo "<div class='oneclick-tab' id='changes-tab' onclick=\"openOneClickTab('changes')\">" . __('Change Templates', 'oneclick') . "</div>";
    echo "</div>";

    // Ticket Tab Content
    echo "<div id='tickets-content' class='oneclick-tab-content'>";
    $tickets_iterator = $DB->request([
        'SELECT' => ['t.id', 't.name'],
        'DISTINCT' => true,
        'FROM' => 'glpi_plugin_oneclick_templates AS t',
        'INNER JOIN' => [
            'glpi_plugin_oneclick_templates_groups AS tg' => [
                'ON' => ['tg' => 'plugin_oneclick_templates_id', 't' => 'id']
            ]
        ],
        'WHERE' => [
            'tg.groups_id' => $groups_ids,
            't.is_active' => 1
        ],
        'ORDER' => 't.name'
    ]);

    echo "<div class='oneclick-grid'>";
    if (count($tickets_iterator) == 0) {
        echo "<p class='center'>" . __('No Ticket templates assigned to your groups.', 'oneclick') . "</p>";
    }
    foreach ($tickets_iterator as $data) {
        echo "<div class='oneclick-card'>";
        echo "<div class='oneclick-title' title='" . htmlspecialchars($data['name'], ENT_QUOTES) . "'>" . $data['name'] . "</div>";
        echo "<div class='oneclick-btn'>";
        echo "<form action='create.php' method='post'>";
        echo Html::hidden('template_id', ['value' => $data['id']]);
        echo "<button type='submit' class='btn btn-primary' style='width:100%'>" . __('Create Ticket') . "</button>";
        Html::closeForm();
        echo "</div></div>";
    }
    echo "</div></div>";

    // Change Tab Content
    echo "<div id='changes-content' class='oneclick-tab-content'>";
    $changes_iterator = $DB->request([
        'SELECT' => ['t.id', 't.name'],
        'DISTINCT' => true,
        'FROM' => 'glpi_plugin_oneclick_changetemplates AS t',
        'INNER JOIN' => [
            'glpi_plugin_oneclick_changetemplategroups AS tg' => [
                'ON' => ['tg' => 'plugin_oneclick_changetemplates_id', 't' => 'id']
            ]
        ],
        'WHERE' => [
            'tg.groups_id' => $groups_ids,
            't.is_active' => 1
        ],
        'ORDER' => 't.name'
    ]);

    echo "<div class='oneclick-grid'>";
    if (count($changes_iterator) == 0) {
        echo "<p class='center'>" . __('No Change templates assigned to your groups.', 'oneclick') . "</p>";
    }
    foreach ($changes_iterator as $data) {
        echo "<div class='oneclick-card'>";
        echo "<div class='oneclick-title' title='" . htmlspecialchars($data['name'], ENT_QUOTES) . "'>" . $data['name'] . "</div>";
        echo "<div class='oneclick-btn'>";
        echo "<form action='createchange.php' method='post'>";
        echo Html::hidden('template_id', ['value' => $data['id']]);
        echo "<button type='submit' class='btn btn-success' style='width:100%'>" . __('Create Change') . "</button>";
        Html::closeForm();
        echo "</div></div>";
    }
    echo "</div></div>";
}

echo "</div>";

Html::footer();
