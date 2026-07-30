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

if (!class_exists('PluginOneclickRights', false)) {
   require_once __DIR__ . '/rights.class.php';
}

class PluginOneclickChangeTemplate extends CommonDBTM
{

   static function getTable($relative = false)
   {
      return 'glpi_plugin_oneclick_changetemplates';
   }

   static $rightname = 'plugin_oneclick';

   static function getTypeName($nb = 0)
   {
      return __('OneClick Change Templates', 'oneclick');
   }

   static function getIcon()
   {
      return 'ti ti-refresh';
   }

   function getTabNameForItem(CommonGLPI $item, $withtemplate = 0)
   {
      if ($item->getType() == 'Group') {
         return __('OneClick Change Templates', 'oneclick');
      }
      return '';
   }

   static function getMenuName()
   {
      return __('Change Templates', 'oneclick');
   }

   function getRawSearchOptions()
   {
      $tab = [];

      $tab[] = [
         'id' => 'common',
         'name' => __('Characteristics')
      ];

      $tab[] = [
         'id' => '1',
         'table' => $this->getTable(),
         'field' => 'name',
         'name' => __('Name'),
         'datatype' => 'itemlink',
         'massiveaction' => false
      ];

      $tab[] = [
         'id' => '2',
         'table' => $this->getTable(),
         'field' => 'id',
         'name' => __('ID'),
         'massiveaction' => false,
         'datatype' => 'number'
      ];

      $tab[] = [
         'id' => '3',
         'table' => $this->getTable(),
         'field' => 'users_id',
         'name' => __('User'),
         'datatype' => 'dropdown',
         'massiveaction' => false
      ];

      $tab[] = [
         'id' => '4',
         'table' => $this->getTable(),
         'field' => 'is_active',
         'name' => __('Active'),
         'datatype' => 'bool',
         'massiveaction' => true
      ];

      $tab[] = [
         'id' => '80',
         'table' => 'glpi_entities',
         'field' => 'completename',
         'name' => __('Entity'),
         'datatype' => 'dropdown'
      ];

      return $tab;
   }

   static function displayTabContentForItem(CommonGLPI $item, $tabnum = 1, $withtemplate = 0)
   {
      if ($item->getType() == 'Group' && $item instanceof Group) {
         self::showGroupTemplates($item);
      }
      return true;
   }

   /**
    * Check custom right
    * @param int $min_right (1 = Operator, 2 = Admin)
    */
   static function hasRight($min_right)
   {
      return PluginOneclickTemplate::hasRight($min_right);
   }

   static function canView(): bool
   {
      // Change template itemtype is admin-managed; operators use the dashboard only.
      return PluginOneclickTemplate::canAdminister();
   }

   static function canCreate(): bool
   {
      return PluginOneclickTemplate::canAdminister();
   }

   static function canUpdate(): bool
   {
      return PluginOneclickTemplate::canAdminister();
   }

   static function canDelete(): bool
   {
      return PluginOneclickTemplate::canAdminister();
   }

   static function canPurge(): bool
   {
      return PluginOneclickTemplate::canAdminister();
   }

   /**
    * Whether the current user may create a Change from this template.
    */
   static function canCurrentUserUseTemplate(int $templates_id): bool
   {
      $groups = array_values($_SESSION['glpigroups'] ?? []);
      if (!PluginOneclickRights::mayAttemptCreate(
         PluginOneclickTemplate::getProfileRights(),
         $templates_id,
         $groups
      )) {
         return false;
      }

      global $DB;
      $where = [
         't.id'         => $templates_id,
         't.is_active'  => 1,
         'tg.groups_id' => $groups,
      ];
      $entity_crit = getEntitiesRestrictCriteria('t', 'entities_id', '', true);
      if (!empty($entity_crit)) {
         $where[] = $entity_crit;
      }

      $iterator = $DB->request([
         'SELECT' => 't.id',
         'FROM'   => 'glpi_plugin_oneclick_changetemplates AS t',
         'INNER JOIN' => [
            'glpi_plugin_oneclick_changetemplategroups AS tg' => [
               'ON' => [
                  'tg' => 'plugin_oneclick_changetemplates_id',
                  't'  => 'id',
               ],
            ],
         ],
         'WHERE' => $where,
         'LIMIT' => 1,
      ]);

      return count($iterator) > 0;
   }

   /**
    * Active Change templates assigned to the current user's groups and visible in entity.
    */
   static function getUsableTemplates()
   {
      global $DB;

      $groups = array_values($_SESSION['glpigroups'] ?? []);
      if ($groups === []) {
         return $DB->request([
            'FROM'  => 'glpi_plugin_oneclick_changetemplates',
            'WHERE' => ['id' => -1],
         ]);
      }

      $where = [
         'tg.groups_id' => $groups,
         't.is_active'  => 1,
      ];
      $entity_crit = getEntitiesRestrictCriteria('t', 'entities_id', '', true);
      if (!empty($entity_crit)) {
         $where[] = $entity_crit;
      }

      return $DB->request([
         'SELECT'   => ['t.id', 't.name'],
         'DISTINCT' => true,
         'FROM'     => 'glpi_plugin_oneclick_changetemplates AS t',
         'INNER JOIN' => [
            'glpi_plugin_oneclick_changetemplategroups AS tg' => [
               'ON' => [
                  'tg' => 'plugin_oneclick_changetemplates_id',
                  't'  => 'id',
               ],
            ],
         ],
         'WHERE' => $where,
         'ORDER' => 't.name',
      ]);
   }

   function getSpecificMassiveActions($checkitem = null): array
   {
      $actions = parent::getSpecificMassiveActions($checkitem);

      if (self::canDelete()) {
         $actions[__CLASS__ . MassiveAction::CLASS_ACTION_SEPARATOR . 'delete'] = _x('button', 'Put in trashbin');
      }

      return $actions;
   }

   static function processMassiveActionsForOneItemtype(MassiveAction $ma, CommonDBTM $item, array $ids)
   {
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

   function prepareInputForAdd($input)
   {
      if (empty($input['users_id'])) {
         $input['users_id'] = Session::getLoginUserID();
      }

      // Build JSON content from form fields
      $content_data = [];

      // Required fields
      if (isset($input['change_name'])) {
         $content_data['name'] = $input['change_name'];
         unset($input['change_name']);
      }

      if (isset($input['change_content'])) {
         $content_data['content'] = $input['change_content'];
         unset($input['change_content']);
      }

      // Calculate actiontime from hours/minutes
      if (isset($input['duration_hours']) || isset($input['duration_minutes'])) {
         $hours = $input['duration_hours'] ?? 0;
         $minutes = $input['duration_minutes'] ?? 0;
         $input['actiontime'] = ($hours * 60) + $minutes;

         unset($input['duration_hours']);
         unset($input['duration_minutes']);
      }

      // Change-specific fields
      $change_fields = [
         'itilcategories_id',
         'priority',
         'urgency',
         'impact',
         'status',
         '_users_id_assign',
         '_groups_id_assign',
         'locations_id',
         'actiontime',
         'impactcontent',
         'controlistcontent',
         'rolloutplancontent',
         'backoutplancontent',
         'checklistcontent'
      ];

      foreach ($change_fields as $field) {
         if (isset($input[$field])) {
            $content_data[$field] = $input[$field];
            unset($input[$field]);
         }
      }

      // Store as JSON
      $input['content'] = json_encode($content_data, JSON_UNESCAPED_UNICODE);

      return $input;
   }

   function prepareInputForUpdate($input)
   {
      return $this->prepareInputForAdd($input);
   }

   function post_addItem()
   {
      PluginOneclickAudit::logEvent(PluginOneclickAudit::ACTION_CHANGE_TEMPLATE_ADD, (int) $this->fields['id']);
   }

   function post_updateItem($history = true)
   {
      PluginOneclickAudit::logEvent(PluginOneclickAudit::ACTION_CHANGE_TEMPLATE_UPDATE, (int) $this->fields['id']);
   }

   function post_deleteItem()
   {
      PluginOneclickAudit::logEvent(PluginOneclickAudit::ACTION_CHANGE_TEMPLATE_DELETE, (int) $this->fields['id']);
   }

   function post_purgeItem()
   {
      PluginOneclickAudit::logEvent(PluginOneclickAudit::ACTION_CHANGE_TEMPLATE_DELETE, (int) $this->fields['id']);
   }

   static function showGroupTemplates(Group $group)
   {
      global $DB;

      $ID = $group->getID();

      echo "<div class='spaced'>";
      echo "<table class='tab_cadre_fixe'>";
      echo "<tr><th>" . __('Assigned OneClick Change Templates', 'oneclick') . "</th></tr>";

      $iterator = $DB->request([
         'SELECT' => 't.name',
         'DISTINCT' => true,
         'FROM' => 'glpi_plugin_oneclick_changetemplategroups AS tg',
         'INNER JOIN' => [
            'glpi_plugin_oneclick_changetemplates AS t' => [
               'ON' => ['tg' => 'plugin_oneclick_changetemplates_id', 't' => 'id']
            ]
         ],
         'WHERE' => ['tg.groups_id' => $ID]
      ]);

      foreach ($iterator as $data) {
         echo "<tr><td>" . htmlspecialchars($data['name'], ENT_QUOTES, 'UTF-8') . "</td></tr>";
      }
      echo "</table></div>";
   }

   /**
    * Display form to create/edit Change template
    */
   function showForm($ID, $options = [])
   {
      $ID = (int) $ID;
      $this->initForm($ID, $options);

      // Decode existing content if editing
      $content_data = [];
      if (!empty($this->fields['content'])) {
         $content_data = json_decode($this->fields['content'], true) ?: [];
      }

      $source_data = [];
      if (isset($_POST['change_name'])) {
         $source_data = $_POST;
      } elseif (isset($_SESSION['plugin_oneclick_change_dump'])) {
         $source_data = $_SESSION['plugin_oneclick_change_dump'];
      }

      // Merge with source data (POST or SESSION)
      if (isset($source_data['change_name'])) {
         $content_data['name'] = $source_data['change_name'];
      }
      if (isset($source_data['change_content'])) {
         $content_data['content'] = $source_data['change_content'];
      }

      // Fields that map directly
      $direct_fields = [
         'itilcategories_id',
         'priority',
         'urgency',
         'impact',
         'status',
         '_users_id_assign',
         '_groups_id_assign',
         'locations_id',
         'impactcontent',
         'controlistcontent',
         'rolloutplancontent',
         'backoutplancontent',
         'checklistcontent'
      ];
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

      // Section heading for clarity (v1.1.1)
      echo "<tr class='tab_bg_1'>";
      echo "<th colspan='4' class='center'>";
      echo "<h2>" . __('Change Template', 'oneclick') . "</h2>";
      echo "</th></tr>";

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
      Change::dropdownPriority([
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
      echo "</td>";

      // Change Title
      echo "<td>" . __('Change Title') . " *</td>";
      echo "<td>";
      echo Html::input('change_name', [
         'value' => $content_data['name'] ?? '',
         'size' => 80
      ]);
      echo "</td></tr>";

      // Description
      echo "<tr class='tab_bg_1'>";
      echo "<td>" . __('Description') . " *</td>";
      echo "<td colspan='3'>";
      Html::textarea([
         'name' => 'change_content',
         'value' => $content_data['content'] ?? '',
         'cols' => 80,
         'rows' => 6,
         'enable_richtext' => true
      ]);
      echo "</td></tr>";

      // Change-specific fields (always visible for Changes)
      echo "<tr class='tab_bg_1'>";
      echo "<td>" . __('Analysis impact') . "</td>";
      echo "<td colspan='3'>";
      Html::textarea([
         'name' => 'impactcontent',
         'value' => $content_data['impactcontent'] ?? '',
         'cols' => 80,
         'rows' => 4,
         'enable_richtext' => true
      ]);
      echo "</td></tr>";

      echo "<tr class='tab_bg_1'>";
      echo "<td>" . __('Control list') . "</td>";
      echo "<td colspan='3'>";
      Html::textarea([
         'name' => 'controlistcontent',
         'value' => $content_data['controlistcontent'] ?? '',
         'cols' => 80,
         'rows' => 4,
         'enable_richtext' => true
      ]);
      echo "</td></tr>";

      echo "<tr class='tab_bg_1'>";
      echo "<td>" . __('Deployment plan') . "</td>";
      echo "<td colspan='3'>";
      Html::textarea([
         'name' => 'rolloutplancontent',
         'value' => $content_data['rolloutplancontent'] ?? '',
         'cols' => 80,
         'rows' => 4,
         'enable_richtext' => true
      ]);
      echo "</td></tr>";

      echo "<tr class='tab_bg_1'>";
      echo "<td>" . __('Backup plan') . "</td>";
      echo "<td colspan='3'>";
      Html::textarea([
         'name' => 'backoutplancontent',
         'value' => $content_data['backoutplancontent'] ?? '',
         'cols' => 80,
         'rows' => 4,
         'enable_richtext' => true
      ]);
      echo "</td></tr>";

      echo "<tr class='tab_bg_1'>";
      echo "<td>" . __('Checklist') . "</td>";
      echo "<td colspan='3'>";
      Html::textarea([
         'name' => 'checklistcontent',
         'value' => $content_data['checklistcontent'] ?? '',
         'cols' => 80,
         'rows' => 4,
         'enable_richtext' => false  // Plain text for checklist
      ]);
      echo "</td></tr>";

      // Complex View Fields - All always visible (v1.1.1)
      echo "<tr class='tab_bg_1'>";
      echo "<td>" . __('Urgency') . "</td>";
      echo "<td>";
      Change::dropdownUrgency([
         'name' => 'urgency',
         'value' => $content_data['urgency'] ?? 3
      ]);
      echo "</td>";
      echo "<td>" . __('Impact') . "</td>";
      echo "<td>";
      Change::dropdownImpact([
         'name' => 'impact',
         'value' => $content_data['impact'] ?? 3
      ]);
      echo "</td></tr>";

      echo "<tr class='tab_bg_1'>";
      echo "<td>" . __('Status') . "</td>";
      echo "<td colspan='3'>";
      Change::dropdownStatus([
         'name' => 'status',
         'value' => $content_data['status'] ?? Change::ACCEPTED
      ]);
      echo "</td></tr>";

      echo "<tr class='tab_bg_1'>";
      echo "<td>" . __('Assigned Group') . "</td>";
      echo "<td>";
      Group::dropdown([
         'name' => '_groups_id_assign',
         'value' => $content_data['_groups_id_assign'] ?? 0,
         'entity' => $this->fields['entities_id'],
         'condition' => ['is_assign' => 1]
      ]);
      echo "</td>";

      echo "<td>" . __('Location') . "</td>";
      echo "<td>";
      Location::dropdown([
         'name' => 'locations_id',
         'value' => $content_data['locations_id'] ?? 0,
         'entity' => $this->fields['entities_id']
      ]);
      echo "</td></tr>";

      // Preview Button
      echo "<tr class='tab_bg_1'>";
      echo "<td colspan='4' class='center'>";
      echo "<button type='button' class='btn btn-primary' onclick='previewChangeTemplate()'>";
      echo "<i class='fas fa-eye'></i> " . __('Preview Change');
      echo "</button>";
      echo "</td></tr>";

      // JavaScript for preview (v1.1.1 - removed view toggle)
      $js_hour = _x('duration', 'hour');
      $js_minute = _x('duration', 'minute');

      echo "<script>
      function previewChangeTemplate() {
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
            
            var name = $('[name=\"change_name\"]').val() || 'Not set';
            
            // Get content - Force TinyMCE to update textarea
            if (typeof tinyMCE !== 'undefined') {
                tinyMCE.triggerSave();
            }
            var content = $('[name=\"change_content\"]').val();
            if (!content || content.trim() === '') content = 'Not set';
            
            // Duration
            var h = $('[name=\"duration_hours\"]').val() || 0;
            var m = $('[name=\"duration_minutes\"]').val() || 0;
            var duration = h + ' ' + '$js_hour' + ' ' + m + ' ' + '$js_minute';
            
            // Change-specific fields
            var impact = $('[name=\"impactcontent\"]').val() || 'Not set';
            var controllist = $('[name=\"controlistcontent\"]').val() || 'Not set';
            var rollout = $('[name=\"rolloutplancontent\"]').val() || 'Not set';
            var backout = $('[name=\"backoutplancontent\"]').val() || 'Not set';
            var checklist = $('[name=\"checklistcontent\"]').val() || 'Not set';
            
            var formData = {
               name: name,
               content: content,
               priority: getFieldText('priority'),
               category: getFieldText('itilcategories_id'),
               entity: getFieldText('entities_id'),
               urgency: getFieldText('urgency'),
               impact: getFieldText('impact'),
               status: getFieldText('status'),
               group: getFieldText('_groups_id_assign'),
               user: getFieldText('_users_id_assign'),
               location: getFieldText('locations_id'),
               duration: duration,
               impactcontent: impact,
               controlistcontent: controllist,
               rolloutplancontent: rollout,
               backoutplancontent: backout,
               checklistcontent: checklist
            };
             
             var preview = '<div class=\"modal\" style=\"display:flex; align-items:center; justify-content:center; position:fixed; z-index:9999; left:0; top:0; width:100%; height:100%; background:rgba(0,0,0,0.6); backdrop-filter:blur(8px);\" onclick=\"this.remove()\">' +
                '<div style=\"background:rgba(255,255,255,0.9); margin:auto; padding:35px; width:90%; max-width:750px; border-radius:30px; border:1px solid rgba(255,255,255,0.2); box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25); max-height:85vh; overflow-y:auto; position:relative;\" onclick=\"event.stopPropagation()\">' +
                '<h2 style=\"margin-top:0; font-weight:800; background:linear-gradient(135deg, #2af598 0%, #009efd 100%); -webkit-background-clip:text; -webkit-fill-color:transparent; color: #4a5568;\">' + '" . __('Change Preview', 'oneclick') . "' + '</h2>' +
                '<table class=\"tab_cadre_fixe\" style=\"width:100%; border-collapse: separate; border-spacing: 0 10px;\">' +
                '<tr><th style=\"width:35%; padding:15px; background:#f7fafc; border-radius:12px 0 0 12px;\">' + '" . __('Field') . "' + '</th><th style=\"background:#f7fafc; border-radius:0 12px 12px 0;\">' + '" . __('Value') . "' + '</th></tr>' +
                '<tr><td><b>' + '" . __('Entity') . "' + '</b></td><td>' + formData.entity + '</td></tr>' +
                '<tr><td><b>' + '" . __('Title') . "' + '</b></td><td>' + formData.name + '</td></tr>' +
                '<tr><td><b>' + '" . __('Category') . "' + '</b></td><td>' + formData.category + '</td></tr>' +
                '<tr><td><b>' + '" . __('Priority') . "' + '</b></td><td>' + formData.priority + '</td></tr>' +
                '<tr><td><b>' + '" . __('Urgency') . "' + '</b></td><td>' + formData.urgency + '</td></tr>' +
                 '<tr><td><b>' + '" . __('Impact') . "' + '</b></td><td>' + formData.impact + '</td></tr>' +
                 '<tr><td><b>' + '" . __('Status') . "' + '</b></td><td>' + formData.status + '</td></tr>' +
                '<tr><td><b>' + '" . __('Assigned Group', 'oneclick') . "' + '</b></td><td>' + formData.group + '</td></tr>' +
                '<tr><td><b>' + '" . __('Assigned User', 'oneclick') . "' + '</b></td><td>' + formData.user + '</td></tr>' +
                '<tr><td><b>' + '" . __('Location') . "' + '</b></td><td>' + formData.location + '</td></tr>' +
                '<tr><td><b>' + '" . __('Duration') . "' + '</b></td><td>' + formData.duration + '</td></tr>' +
                '<tr><td><b style=\"display:block; margin-bottom:10px;\">' + '" . __('Description') . "' + '</b></td><td><div style=\"background:#f8fafc; padding:15px; border-radius:12px; border:1px solid #edf2f7; font-size:0.95em;\">' + formData.content + '</div></td></tr>' +
                '<tr><td><b style=\"display:block; margin-bottom:10px;\">' + '" . __('Impact Analysis') . "' + '</b></td><td><div style=\"background:#fff0f0; padding:15px; border-radius:12px; border:1px solid #fed7d7; font-size:0.95em;\">' + formData.impactcontent + '</div></td></tr>' +
                '<tr><td><b style=\"display:block; margin-bottom:10px;\">' + '" . __('Control list') . "' + '</b></td><td><div style=\"background:#f0fff4; padding:15px; border-radius:12px; border:1px solid #c6f6d5; font-size:0.95em;\">' + formData.controlistcontent + '</div></td></tr>' +
                '<tr><td><b style=\"display:block; margin-bottom:10px;\">' + '" . __('Deployment plan') . "' + '</b></td><td><div style=\"background:#ebf8ff; padding:15px; border-radius:12px; border:1px solid #bee3f8; font-size:0.95em;\">' + formData.rolloutplancontent + '</div></td></tr>' +
                '<tr><td><b style=\"display:block; margin-bottom:10px;\">' + '" . __('Backup plan') . "' + '</b></td><td><div style=\"background:#fffaf0; padding:15px; border-radius:12px; border:1px solid #feebc8; font-size:0.95em;\">' + formData.backoutplancontent + '</div></td></tr>' +
                '<tr><td><b style=\"display:block; margin-bottom:10px;\">' + '" . __('Checklist', 'oneclick') . "' + '</b></td><td><div style=\"background:#f7fafc; padding:15px; border-radius:12px; border:1px solid #e2e8f0; font-size:0.95em; white-space:pre-wrap;\">' + formData.checklistcontent + '</div></td></tr>' +
                '</table>' +
                '<div style=\"text-align:center; margin-top:30px;\">' +
                '<button class=\"btn btn-primary\" style=\"border-radius:20px; padding:12px 40px; font-weight:700; background:linear-gradient(135deg, #2af598 0%, #009efd 100%); border:none;\" onclick=\"this.closest(\'.modal\').remove()\">' + '" . __('Close') . "' + '</button>' +
                '</div></div></div>';
             
             $('body').append(preview);
          } catch(e) {
             alert('Preview error: ' + e.message);
             console.error(e);
          }
       }
       </script>";

      if ($ID <= 0) {
         $options['add'] = true;
      } else {
         $options['update'] = true;
      }
      $this->showFormButtons($options);
      return true;
   }

}
