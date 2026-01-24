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

if (!defined('GLPI_ROOT')) {
   die("Sorry. You can't access this file directly");
}

class PluginOneclickTemplate extends CommonDBTM {

   static $rightname = 'plugin_oneclick';

   static function getTypeName($nb = 0) {
      return __('OneClick Templates', 'oneclick');
   }

   static function getIcon() {
      return 'ti ti-click';
   }

   function getTabNameForItem(CommonGLPI $item, $withtemplate = 0) {
      if ($item->getType() == 'Group') {
         return __('OneClick Templates', 'oneclick');
      }
      return '';
   }

   static function getMenuName() {
       return __('OneClick Admin', 'oneclick');
   }

   static function getMenuContent() {
       $menu = [];
       
       // Operator Menu (Dashboard) - Right value 1
       if (self::hasRight(1)) { 
           $menu['title'] = __('OneClick Dashboard', 'oneclick');
           $menu['page']  = '/plugins/oneclick/front/dashboard.php';
           $menu['icon']  = 'ti ti-dashboard';
       }

       // Admin Menu - Right value 2
       if (self::hasRight(2)) {
           $menu['title'] = self::getMenuName();
           $menu['page']  = '/plugins/oneclick/front/pluginoneclicktemplate.php';
           $menu['icon']  = self::getIcon();
       }
       
       return $menu;
   }

   function getRawSearchOptions() {
       $tab = [];

       $tab[] = [
           'id'                 => 'common',
           'name'               => __('Characteristics')
       ];

       $tab[] = [
           'id'                 => '1',
           'table'              => $this->getTable(),
           'field'              => 'name',
           'name'               => __('Name'),
           'datatype'           => 'itemlink',
           'massiveaction'      => false
       ];

       $tab[] = [
           'id'                 => '2',
           'table'              => $this->getTable(),
           'field'              => 'id',
           'name'               => __('ID'),
           'massiveaction'      => false,
           'datatype'           => 'number'
       ];

       $tab[] = [
        'id'                 => '3',
        'table'              => $this->getTable(),
        'field'              => 'users_id',
        'name'               => __('User'),
        'datatype'           => 'dropdown',
        'massiveaction'      => false
    ];

       $tab[] = [
        'id'                 => '4',
        'table'              => $this->getTable(),
        'field'              => 'is_active',
        'name'               => __('Active'),
        'datatype'           => 'bool',
        'massiveaction'      => true
    ];

       return $tab;
   }

   static function displayTabContentForItem(CommonGLPI $item, $tabnum = 1, $withtemplate = 0) {
      if ($item->getType() == 'Group') {
         self::showGroupTemplates($item);
      }
      return true;
   }

   static function canView(): bool {
      // Check if user has "Admin OneClick" right (bit 2) or "Operator" (bit 1)
      return self::hasRight(2) || self::hasRight(1);
   }

   static function canCreate(): bool {
      return self::hasRight(2);
   }

   static function canUpdate(): bool {
      return self::hasRight(2);
   }

   static function canDelete(): bool {
      return self::hasRight(2);
   }

   static function canPurge(): bool {
      return self::hasRight(2);
   }

   function getSpecificMassiveActions($checkitem = null): array {
      $actions = parent::getSpecificMassiveActions($checkitem);
      
      if (self::canDelete()) {
         $actions[__CLASS__ . MassiveAction::CLASS_ACTION_SEPARATOR . 'delete'] = _x('button', 'Put in trashbin');
      }
      
      return $actions;
   }

   static function processMassiveActionsForOneItemtype(MassiveAction $ma, CommonDBTM $item, array $ids) {
      switch ($ma->getAction()) {
         case 'delete':
            foreach ($ids as $id) {
               if ($item->can($id, DELETE)) {
                  if ($item->delete(['id' => $id])) {
                     $ma->itemDone($item->getType(), $id, MassiveAction::ACTION_OK);
                  } else {
                     $ma->itemDone($item->getType(), $id, MassiveAction::ACTION_KO);
                  }
               } else {
                  $ma->itemDone($item->getType(), $id, MassiveAction::ACTION_NORIGHT);
               }
            }
            return;
      }
      parent::processMassiveActionsForOneItemtype($ma, $item, $ids);
   }

   /**
    * Check custom right
    * @param int $min_right (1 = Operator, 2 = Admin)
    */
   static function hasRight($min_right) {
       global $DB;
       if (!isset($_SESSION['glpiactiveprofile']['id'])) return false;
       
       $profile_id = $_SESSION['glpiactiveprofile']['id'];
       
       // Cache?
       if (isset($_SESSION['glpi_plugin_oneclick_rights'])) {
           return ($_SESSION['glpi_plugin_oneclick_rights'] & $min_right);
       }
       
       $iterator = $DB->request([
           'FROM' => 'glpi_plugin_oneclick_profiles',
           'WHERE' => ['profiles_id' => $profile_id]
       ]);
       
       $rights = 0;
       if (count($iterator)) {
           $data = $iterator->current();
           $rights = $data['rights'];
       }
       
       // Store in session to avoid DB call every time
       $_SESSION['glpi_plugin_oneclick_rights'] = $rights;
       
       return ($rights & $min_right);
   }

   /**
    * Display form to create/edit template
    */
   function showForm($ID, $options = []) {
      $this->initForm($ID, $options);
      
      // DEBUG: Remove failing logs
      // file_put_contents(...)
      
      // DB Migration Check (Auto-add is_active column)
      global $DB;
      if (!$DB->fieldExists($this->getTable(), 'is_active')) {
          try {
              $DB->query("ALTER TABLE `" . $this->getTable() . "` ADD `is_active` TINYINT NOT NULL DEFAULT '1'");
          } catch (\Exception $e) {
              // Ignore errors (e.g. duplicate column if cache was stale)
          }
      }

      // Decode existing content if editing
      $content_data = [];
      if (!empty($this->fields['content'])) {
         $content_data = json_decode($this->fields['content'], true) ?: [];
      }
      
      $source_data = [];
      if (isset($_POST['ticket_name'])) {
          $source_data = $_POST;
      } elseif (isset($_SESSION['plugin_oneclick_dump'])) {
          $source_data = $_SESSION['plugin_oneclick_dump'];
      }
      
      // Merge with source data (POST or SESSION)
      if (isset($source_data['ticket_name'])) {
         $content_data['name'] = $source_data['ticket_name'];
      }
      if (isset($source_data['ticket_content'])) {
         $content_data['content'] = $source_data['ticket_content'];
      }
      
      // Fields that map directly
      $direct_fields = ['itilcategories_id', 'priority', 'urgency', 'impact', 'type', 'status', '_users_id_assign', '_groups_id_assign', 'locations_id'];
      foreach ($direct_fields as $f) {
         if (isset($source_data[$f])) {
            $content_data[$f] = $source_data[$f];
         }
      }
      
      // Duration specialized fields handling
      if (isset($source_data['duration_hours']) || isset($source_data['duration_minutes'])) {
          $h = $source_data['duration_hours'] ?? 0;
          $m = $source_data['duration_minutes'] ?? 0;
          $content_data['actiontime'] = ($h * 60) + $m;
      }
      
      // Also restore main OneClick template fields
      if (isset($source_data['entities_id'])) {
         $this->fields['entities_id'] = $source_data['entities_id'];
      }
      if (isset($source_data['name'])) {
         $this->fields['name'] = $source_data['name'];
      }
      if (isset($source_data['is_recursive'])) {
         $this->fields['is_recursive'] = $source_data['is_recursive'];
      }
      if (isset($source_data['is_active'])) {
         $this->fields['is_active'] = $source_data['is_active'];
      } elseif (!isset($this->fields['is_active'])) {
         $this->fields['is_active'] = 1; // Default true
      }

      $this->showFormHeader($options);
      
      // View mode toggle
      $view_mode = $_SESSION['plugin_oneclick_view_mode'] ?? 'simple';
      
      echo "<tr class='tab_bg_1'>";
      echo "<td colspan='4' class='center'>";
      echo "<button type='button' class='btn btn-sm' onclick='toggleViewMode(\"simple\")' id='btn_simple'>" . __('Simple View') . "</button>";
      echo "<button type='button' class='btn btn-sm' onclick='toggleViewMode(\"complex\")' id='btn_complex'>" . __('Complex View') . "</button>";
      echo Html::hidden('view_mode', ['value' => $view_mode, 'id' => 'view_mode']);
      echo "</td></tr>";
      
      // Template Name
      echo "<tr class='tab_bg_1'>";
      echo "<td>" . __('Template Name') . " *</td>";
      echo "<td colspan='3'>";
      echo Html::input('name', ['value' => $this->fields['name'], 'size' => 50]);
      echo "</td></tr>";
      
      // Entity Selection
      echo "<tr class='tab_bg_1'>";
      echo "<td>" . __('Entity') . " *</td>";
      echo "<td>";
      Entity::dropdown([
         'name' => 'entities_id',
         'value' => $this->fields['entities_id'],
         'entity' => $_SESSION['glpiactiveentities'],
         'on_change' => 'this.form.submit()'
      ]);
      echo "</td>";
      echo "<td>" . __('Child entities') . "</td>";
      echo "<td>";
      Dropdown::showYesNo('is_recursive', $this->fields['is_recursive']);
      echo "</td></tr>";

      // Active Status
      echo "<tr class='tab_bg_1'>";
      echo "<td>" . __('Active') . "</td>";
      echo "<td colspan='3'>";
      Dropdown::showYesNo('is_active', $this->fields['is_active']);
      echo "</td></tr>";
      
      // Category
      echo "<tr class='tab_bg_1'>";
      echo "<td>" . __('Category') . " *</td>";
      echo "<td colspan='3'>";
      ITILCategory::dropdown([
         'name' => 'itilcategories_id',
         'value' => $content_data['itilcategories_id'] ?? 0,
         'entity' => $this->fields['entities_id']
      ]);
      echo "</td></tr>";
      
      // Priority
      echo "<tr class='tab_bg_1'>";
      echo "<td>" . __('Priority') . " *</td>";
      echo "<td>";
      Ticket::dropdownPriority([
         'name' => 'priority',
         'value' => $content_data['priority'] ?? 3
      ]);
      echo "</td>";
      
      // Duration / Time to record
      echo "<td>" . __('Duration') . "</td>";
      echo "<td>";
      $actiontime = $content_data['actiontime'] ?? 0; // in minutes
      
      $hours = floor($actiontime / 60);
      $minutes = $actiontime % 60;
      
      echo __('Hours') . "&nbsp;";
      Dropdown::showNumber('duration_hours', [
          'value' => $hours,
          'min' => 0,
          'max' => 24,
          'step' => 1
      ]);
      
      echo "&nbsp;&nbsp;" . __('Minutes') . "&nbsp;";
      Dropdown::showNumber('duration_minutes', [
          'value' => $minutes,
          'min' => 0,
          'max' => 59, 
          'step' => 1
      ]);
      echo "</td></tr>";
      
      echo "<tr class='tab_bg_1'>";
      echo "<td>" . __('Assigned to') . "</td>";
      echo "<td>";
      User::dropdown([
         'name' => '_users_id_assign',
         'value' => $content_data['_users_id_assign'] ?? 0,
         'right' => 'own_ticket',
         'entity' => $this->fields['entities_id']
      ]);
      echo "</td></tr>";
      
      // Ticket Title
      echo "<tr class='tab_bg_1'>";
      echo "<td>" . __('Ticket Title') . " *</td>";
      echo "<td colspan='3'>";
      echo Html::input('ticket_name', [
         'value' => $content_data['name'] ?? '',
         'size' => 80
      ]);
      echo "</td></tr>";
      
      // Description
      echo "<tr class='tab_bg_1'>";
      echo "<td>" . __('Description') . " *</td>";
      echo "<td colspan='3'>";
      Html::textarea([
         'name' => 'ticket_content',
         'value' => $content_data['content'] ?? '',
         'cols' => 80,
         'rows' => 6,
         'enable_richtext' => true
      ]);
      echo "</td></tr>";
      
      // Complex View Fields (hidden by default)
      echo "<tr class='tab_bg_1 complex-field' style='display:none;'>";
      echo "<td>" . __('Urgency') . "</td>";
      echo "<td>";
      Ticket::dropdownUrgency([
         'name' => 'urgency',
         'value' => $content_data['urgency'] ?? 3
      ]);
      echo "</td>";
      echo "<td>" . __('Impact') . "</td>";
      echo "<td>";
      Ticket::dropdownImpact([
         'name' => 'impact',
         'value' => $content_data['impact'] ?? 3
      ]);
      echo "</td></tr>";
      
      echo "<tr class='tab_bg_1 complex-field' style='display:none;'>";
      echo "<td>" . __('Type') . "</td>";
      echo "<td>";
      Ticket::dropdownType('type', ['value' => $content_data['type'] ?? Ticket::INCIDENT_TYPE]);
      echo "</td>";
      echo "<td>" . __('Status') . "</td>";
      echo "<td>";
      Ticket::dropdownStatus([
         'name' => 'status',
         'value' => $content_data['status'] ?? Ticket::INCOMING
      ]);
      echo "</td></tr>";
      
      echo "<tr class='tab_bg_1 complex-field' style='display:none;'>";
      echo "<td>" . __('Assigned Group') . "</td>";
      echo "<td colspan='3'>";
      Group::dropdown([
         'name' => '_groups_id_assign',
         'value' => $content_data['_groups_id_assign'] ?? 0,
         'entity' => $this->fields['entities_id'],
         'condition' => ['is_assign' => 1]
      ]);
      echo "</td></tr>";
      
      echo "<tr class='tab_bg_1 complex-field' style='display:none;'>";
      echo "<td>" . __('Location') . "</td>";
      echo "<td colspan='3'>";
      Location::dropdown([
         'name' => 'locations_id',
         'value' => $content_data['locations_id'] ?? 0,
         'entity' => $this->fields['entities_id']
      ]);
      echo "</td></tr>";
      
      // Preview Button
      echo "<tr class='tab_bg_1'>";
      echo "<td colspan='4' class='center'>";
      echo "<button type='button' class='btn btn-primary' onclick='previewTemplate()'>";
      echo "<i class='fas fa-eye'></i> " . __('Preview Ticket');
      echo "</button>";
      echo "</td></tr>";
      
      // JavaScript for view toggle and preview
      $js_hour = _x('duration', 'hour');
      $js_minute = _x('duration', 'minute');
      
      echo "<script>
      function toggleViewMode(mode) {
         document.getElementById('view_mode').value = mode;
         var complexFields = document.querySelectorAll('.complex-field');
         if (mode === 'complex') {
            complexFields.forEach(function(el) { el.style.display = ''; });
            document.getElementById('btn_complex').classList.add('btn-primary');
            document.getElementById('btn_simple').classList.remove('btn-primary');
         } else {
            complexFields.forEach(function(el) { el.style.display = 'none'; });
            document.getElementById('btn_simple').classList.add('btn-primary');
            document.getElementById('btn_complex').classList.remove('btn-primary');
         }
      }
      
      function previewTemplate() {
         try {
            var $ = jQuery;
            
            // Helper to get text from Select or Fallback
            function getFieldText(fieldName) {
                var el = $('[name=\"' + fieldName + '\"]');
                if (el.length === 0) return 'Not set';
                
                // If standard select
                if (el.is('select')) {
                    var txt = el.find('option:selected').text();
                    if (txt && txt.trim() !== '') return txt;
                }
                
                // Check if there is a Select2 container nearby
                var s2 = el.next('.select2-container');
                if (s2.length > 0) {
                    return s2.find('.select2-selection__rendered').text() || 'Not set';
                }
                
                return el.val() || 'Not set';
            }
            
            var name = $('[name=\"ticket_name\"]').val() || 'Not set';
            
            // Get content - Force TinyMCE to update textarea
            if (typeof tinyMCE !== 'undefined') {
                tinyMCE.triggerSave();
            }
            var content = $('[name=\"ticket_content\"]').val(); // Read directly from textarea now
            if (!content || content.trim() === '') content = 'Not set';
            
            // Duration
            var h = $('[name=\"duration_hours\"]').val() || 0;
            var m = $('[name=\"duration_minutes\"]').val() || 0;
            var duration = h + ' ' + '$js_hour' + ' ' + m + ' ' + '$js_minute';
            
            var formData = {
               name: name,
               content: content,
               priority: getFieldText('priority'),
               category: getFieldText('itilcategories_id'),
                entity: getFieldText('entities_id'),
                urgency: getFieldText('urgency'),
                impact: getFieldText('impact'),
                type: getFieldText('type'),
                status: getFieldText('status'),
                group: getFieldText('_groups_id_assign'),
                user: getFieldText('_users_id_assign'),
                location: getFieldText('locations_id'),
                duration: duration
             };
             
             var preview = '<div class=\"modal\" style=\"display:block; position:fixed; z-index:9999; left:0; top:0; width:100%; height:100%; background:rgba(0,0,0,0.5);\" onclick=\"this.remove()\">' +
                '<div style=\"background:white; margin:5% auto; padding:20px; width:80%; max-width:800px; border-radius:8px; max-height:80vh; overflow-y:auto;\" onclick=\"event.stopPropagation()\">' +
                '<h2>Ticket Preview</h2>' +
                '<table class=\"tab_cadre_fixe\" style=\"width:100%\">' +
                '<tr><th style=\"width:30%\">Field</th><th>Value</th></tr>' +
                '<tr><td><b>Entity</b></td><td>' + formData.entity + '</td></tr>' +
                '<tr><td><b>Title</b></td><td>' + formData.name + '</td></tr>' +
                '<tr><td><b>Category</b></td><td>' + formData.category + '</td></tr>' +
                '<tr><td><b>Priority</b></td><td>' + formData.priority + '</td></tr>' +
                '<tr><td><b>Urgency</b></td><td>' + formData.urgency + '</td></tr>' +
                '<tr><td><b>Impact</b></td><td>' + formData.impact + '</td></tr>' +
                '<tr><td><b>Type</b></td><td>' + formData.type + '</td></tr>' +
                '<tr><td><b>Status</b></td><td>' + formData.status + '</td></tr>' +
                '<tr><td><b>Assigned Group</b></td><td>' + formData.group + '</td></tr>' +
                '<tr><td><b>Assigned User</b></td><td>' + formData.user + '</td></tr>' +
                '<tr><td><b>Location</b></td><td>' + formData.location + '</td></tr>' +
                '<tr><td><b>Duration</b></td><td>' + formData.duration + '</td></tr>' +
                '<tr><td><b>Description</b></td><td>' + formData.content + '</td></tr>' +
                '</table>' +
                '<div style=\"text-align:center; margin-top:20px;\">' +
                '<button class=\"btn btn-secondary\" onclick=\"this.closest(\'.modal\').remove()\">Close</button>' +
                '</div></div></div>';
             
             $('body').append(preview);
          } catch(e) {
             alert('Preview error: ' + e.message);
             console.error(e);
          }
       }
       
       // Initialize view mode
       toggleViewMode('" . $view_mode . "');
       </script>";
      
      $this->showFormButtons($options);
      return true;
   }

   function prepareInputForAdd($input) {
      if (empty($input['users_id'])) {
         $input['users_id'] = Session::getLoginUserID();
      }
      
      // Build JSON content from form fields
      $content_data = [];
      
      // Required fields
      if (isset($input['ticket_name'])) {
         $content_data['name'] = $input['ticket_name'];
         unset($input['ticket_name']);
      }
      
      if (isset($input['ticket_content'])) {
         $content_data['content'] = $input['ticket_content'];
         unset($input['ticket_content']);
      }
      
      // Calculate actiontime from hours/minutes
      if (isset($input['duration_hours']) || isset($input['duration_minutes'])) {
         $hours = $input['duration_hours'] ?? 0;
         $minutes = $input['duration_minutes'] ?? 0;
         $input['actiontime'] = ($hours * 60) + $minutes;
         
         unset($input['duration_hours']);
         unset($input['duration_minutes']);
      }

      // Optional ticket fields
      $ticket_fields = [
         'itilcategories_id', 'priority', 'urgency', 'impact', 
         'type', 'status', '_users_id_assign', '_groups_id_assign', 
         'locations_id', 'actiontime'
      ];
      
      foreach ($ticket_fields as $field) {
         if (isset($input[$field]) && $input[$field] > 0) {
            $content_data[$field] = $input[$field];
            unset($input[$field]);
         }
      }
      
      // Store as JSON
      $input['content'] = json_encode($content_data, JSON_UNESCAPED_UNICODE);
      
      // Save view mode preference
      if (isset($input['view_mode'])) {
         $_SESSION['plugin_oneclick_view_mode'] = $input['view_mode'];
         unset($input['view_mode']);
      }
      
      return $input;
   }

   function prepareInputForUpdate($input) {
      return $this->prepareInputForAdd($input);
   }
   
   static function showGroupTemplates(Group $group) {
       global $DB;
       
       $ID = $group->getID();
       
       echo "<div class='spaced'>";
       echo "<table class='tab_cadre_fixe'>";
       echo "<tr><th>" . __('Assigned OneClick Templates', 'oneclick') . "</th></tr>";
       
       $iterator = $DB->request([
           'SELECT' => 't.name',
           'FROM' => 'glpi_plugin_oneclick_templates_groups',
           'AS' => 'tg',
           'INNER JOIN' => [
               'glpi_plugin_oneclick_templates' => [
                   'ON' => ['tg' => 'plugin_oneclick_templates_id', 'glpi_plugin_oneclick_templates' => 'id'],
                   'AS' => 't'
               ]
           ],
           'WHERE' => ['tg.groups_id' => $ID]
       ]);
       
       foreach ($iterator as $data) {
           echo "<tr><td>" . $data['name'] . "</td></tr>";
       }
       echo "</table></div>";
   }

}
