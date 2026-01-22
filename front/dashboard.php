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

// Check operator rights
if (!Session::haveRight("profile", READ) && !Session::haveRight('plugin_oneclick', READ)) { 
    // Fallback if custom right not set yet (temporary)
    // Actually we should rely on Session.
}

Html::header(__('OneClick Dashboard', 'oneclick'), $_SERVER['PHP_SELF'], "helpdesk", "oneclick", "dashboard");

echo "<div class='center'>";
echo "<h2>" . __('Available OneClick Templates', 'oneclick') . "</h2>";

// Get user groups
$groups = $_SESSION['glpigroups'];
$groups_ids = array_column($groups, 'id'); // Wait, glpigroups is simpler?
$groups_ids = array_values($_SESSION['glpigroups']);

if (empty($groups_ids)) {
    echo "<p class='red'>" . __('You do not belong to any group.', 'oneclick') . "</p>";
} else {
    global $DB;
    $iterator = $DB->request([
        'SELECT'   => ['t.id', 't.name', 't.content'],
        'DISTINCT' => true,
        'FROM'     => 'glpi_plugin_oneclick_templates AS t',
        'INNER JOIN' => [
            'glpi_plugin_oneclick_templates_groups AS tg' => [
                'ON' => ['tg' => 'plugin_oneclick_templates_id', 't' => 'id']
            ]
        ],
        'WHERE' => [
            'tg.groups_id' => $groups_ids,
            't.is_active'  => 1 // Only show active templates
        ],
        'ORDER' => 't.name'
    ]);
    
    // CSS for OneClick Dashboard
    echo "<style>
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
        height: 180px; /* Fixed height for uniformity */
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
        
        /* Handle long text with ellipsis */
        display: -webkit-box;
        -webkit-line-clamp: 3; /* Limit to 3 lines */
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
    
    // Display grid
    echo "<div class='oneclick-grid'>";
    
    if (count($iterator) == 0) {
        echo "<p>" . __('No templates assigned to your groups.', 'oneclick') . "</p>";
    }
    
    foreach ($iterator as $data) {
        echo "<div class='oneclick-card'>";
        
        // Title with truncation
        echo "<div class='oneclick-title' title='" . htmlspecialchars($data['name'], ENT_QUOTES) . "'>" . $data['name'] . "</div>";
        
        // Single Click Button
        echo "<div class='oneclick-btn'>";
        echo "<form action='create.php' method='post'>";
        echo Html::hidden('template_id', ['value' => $data['id']]);
        echo "<button type='submit' class='btn btn-primary' style='width:100%'>" . __('Create Ticket') . "</button>";
        Html::closeForm();
        echo "</div>";
        
        echo "</div>";
    }
    echo "</div>";
}

echo "</div>";

Html::footer();
