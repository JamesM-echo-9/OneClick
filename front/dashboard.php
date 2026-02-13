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

// Check operator rights (1 = Operator)
if (!PluginOneclickTemplate::hasRight(1)) {
    Html::displayRightError();
}

Html::header(__('OneClick Dashboard', 'oneclick'), $_SERVER['PHP_SELF'], "helpdesk", "oneclick", "dashboard");

echo "<div class='oneclick-container'>";

echo "<div class='oneclick-header'>";
echo "<h2>" . __('OneClick Dashboard', 'oneclick') . "</h2>";
echo "<p class='text-muted'>" . __('Select a template to create a pre-populated item instantly.', 'oneclick') . "</p>";

// Search Bar
echo "<div style='max-width: 500px; margin: 30px auto 0 auto; position: relative;'>";
echo "<input type='text' id='template-search' class='form-control' placeholder='" . __('Search templates...', 'oneclick') . "' style='border-radius: 25px; padding: 15px 25px 15px 45px; border: 1px solid rgba(0,0,0,0.1); box-shadow: var(--shadow-sm); font-size: 1.1em;'>";
echo "<i class='fas fa-search' style='position: absolute; left: 18px; top: 50%; transform: translateY(-50%); color: #a0aec0;'></i>";
echo "</div>";

echo "</div>";

// Get user groups
$groups_ids = array_values($_SESSION['glpigroups']);

if (empty($groups_ids)) {
    echo "<div class='alert alert-danger center'>" . __('You do not belong to any group. Please contact your administrator.', 'oneclick') . "</div>";
} else {
    global $DB;

    // CSS and JS for OneClick Dashboard Tabs
    // CSS and JS for OneClick Dashboard
    echo "<style>
    :root {
        --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --secondary-gradient: linear-gradient(135deg, #2af598 0%, #009efd 100%);
        --card-bg: rgba(255, 255, 255, 0.95);
        --glass-bg: rgba(255, 255, 255, 0.7);
        --shadow-sm: 0 2px 4px rgba(0,0,0,0.05);
        --shadow-md: 0 10px 20px rgba(0,0,0,0.1);
        --radius-lg: 16px;
    }
    
    .oneclick-container {
        max-width: 1200px;
        margin: 40px auto;
        padding: 0 20px;
    }
    
    .oneclick-header {
        text-align: center;
        margin-bottom: 40px;
    }
    
    .oneclick-header h2 {
        font-size: 2.5em;
        font-weight: 800;
        background: var(--primary-gradient);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        margin-bottom: 10px;
        letter-spacing: -0.5px;
    }
    
    .oneclick-tabs {
        display: flex;
        justify-content: center;
        gap: 15px;
        margin-bottom: 40px;
        background: #f1f3f5;
        padding: 8px;
        border-radius: 40px;
        width: fit-content;
        margin-left: auto;
        margin-right: auto;
    }
    
    .oneclick-tab {
        padding: 12px 40px;
        cursor: pointer;
        font-weight: 600;
        color: #748892;
        border-radius: 35px;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        font-size: 0.95em;
    }
    
    .oneclick-tab.active {
        background: #fff;
        color: #2c3e50;
        box-shadow: var(--shadow-sm);
    }
    
    .oneclick-tab-content {
        display: none;
        animation: slideUp 0.5s ease-out;
    }
    
    @keyframes slideUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .oneclick-tab-content.active {
        display: block;
    }
    
    .oneclick-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 25px;
    }
    
    .oneclick-card {
        background: var(--card-bg);
        border: 1px solid rgba(0,0,0,0.03);
        border-radius: var(--radius-lg);
        padding: 30px;
        text-align: center;
        box-shadow: var(--shadow-sm);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        min-height: 220px;
        position: relative;
        overflow: hidden;
    }
    
    .oneclick-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0; height: 4px;
        background: var(--primary-gradient);
        opacity: 0;
        transition: opacity 0.3s;
    }
    
    #changes-content .oneclick-card::before {
        background: var(--secondary-gradient);
    }
    
    .oneclick-card:hover {
        transform: translateY(-10px);
        box-shadow: var(--shadow-md);
        border-color: rgba(102, 126, 234, 0.3);
    }
    
    .oneclick-card:hover::before {
        opacity: 1;
    }
    
    .oneclick-title {
        font-size: 1.3em;
        font-weight: 700;
        margin-bottom: 20px;
        color: #1a202c;
        line-height: 1.3;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;  
        overflow: hidden;
    }
    
    .oneclick-btn button {
        border-radius: 12px;
        padding: 12px 24px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-size: 0.85em;
        transition: all 0.3s;
        border: none;
    }
    
    .btn-primary-gradient {
        background: var(--primary-gradient);
        color: white !important;
    }
    
    .btn-success-gradient {
        background: var(--secondary-gradient);
        color: white !important;
    }
    
    .btn-primary-gradient:hover, .btn-success-gradient:hover {
        filter: brightness(1.1);
        transform: scale(1.02);
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }
    </style>";

    echo "<script>
    function openOneClickTab(tabName) {
        $('.oneclick-tab-content').removeClass('active');
        $('.oneclick-tab').removeClass('active');
        $('#' + tabName + '-content').addClass('active');
        $('#' + tabName + '-tab').addClass('active');
        
        // Clear search when switching tabs
        $('#template-search').val('').trigger('input');
        localStorage.setItem('oneclick_active_tab', tabName);
    }

    $(document).ready(function() {
        let activeTab = localStorage.getItem('oneclick_active_tab') || 'tickets';
        openOneClickTab(activeTab);
        
        // Real-time search filter
        $('#template-search').on('input', function() {
            var val = $(this).val().toLowerCase();
            var activeContent = $('.oneclick-tab-content.active');
            var cards = activeContent.find('.oneclick-card');
            
            cards.each(function() {
                var text = $(this).find('.oneclick-title').text().toLowerCase();
                $(this).toggle(text.indexOf(val) > -1);
            });
            
            // Show 'No Results' message if grid is empty after filtering
            var activeGrid = activeContent.find('.oneclick-grid');
            var visibleCards = cards.filter(':visible').length;
            var emptyMsg = activeGrid.find('.no-results-msg');
            
            if (visibleCards === 0 && val !== '') {
                if (emptyMsg.length === 0) {
                    activeGrid.append('<div class=\"no-results-msg\" style=\"grid-column: 1/-1; text-align: center; padding: 40px; color: #718096;\"><i class=\"fas fa-search\" style=\"font-size: 2em; display: block; margin-bottom: 10px; opacity: 0.5;\"></i>' + '" . __('No templates match your search.', 'oneclick') . "' + '</div>');
                }
            } else {
                emptyMsg.remove();
            }
        });
    });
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
        echo "<div style='grid-column: 1/-1; text-align: center; padding: 40px; background: rgba(0,0,0,0.02); border-radius: 12px;'>" . __('No Ticket templates assigned to your groups.', 'oneclick') . "</div>";
    }
    foreach ($tickets_iterator as $data) {
        echo "<div class='oneclick-card'>";
        echo "<div class='oneclick-title' title='" . htmlspecialchars($data['name'], ENT_QUOTES) . "'>" . $data['name'] . "</div>";
        echo "<div class='oneclick-btn'>";
        echo "<form action='create.php' method='post'>";
        echo Html::hidden('template_id', ['value' => $data['id']]);
        echo "<button type='submit' class='btn btn-primary-gradient' style='width:100%'>" . __('Create Ticket') . "</button>";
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
        echo "<div style='grid-column: 1/-1; text-align: center; padding: 40px; background: rgba(0,0,0,0.02); border-radius: 12px;'>" . __('No Change templates assigned to your groups.', 'oneclick') . "</div>";
    }
    foreach ($changes_iterator as $data) {
        echo "<div class='oneclick-card'>";
        echo "<div class='oneclick-title' title='" . htmlspecialchars($data['name'], ENT_QUOTES) . "'>" . $data['name'] . "</div>";
        echo "<div class='oneclick-btn'>";
        echo "<form action='createchange.php' method='post'>";
        echo Html::hidden('template_id', ['value' => $data['id']]);
        echo "<button type='submit' class='btn btn-success-gradient' style='width:100%'>" . __('Create Change') . "</button>";
        Html::closeForm();
        echo "</div></div>";
    }
    echo "</div></div>";
}

echo "</div>";

Html::footer();
