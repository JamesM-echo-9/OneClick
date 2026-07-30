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

class PluginOneclickTemplate extends CommonDBTM {

   static $rightname = 'plugin_oneclick';

   /** Profile right bit: use OneClick templates (operator). */
   const RIGHT_OPERATOR = PluginOneclickRights::OPERATOR;

   /** Profile right bit: manage OneClick templates (admin). */
   const RIGHT_ADMIN = PluginOneclickRights::ADMIN;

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

   /**
    * Admin menu only (Assistance dashboard is PluginOneclickDashboard).
    */
   static function getMenuContent() {
       if (!self::canAdminister()) {
           return [];
       }

       return [
           'title' => self::getMenuName(),
           'page'  => Plugin::getWebDir('oneclick') . '/front/pluginoneclicktemplate.php',
           'icon'  => self::getIcon(),
       ];
   }

   /**
    * Operator or admin may open the dashboard / create from templates.
    */
   static function canOperate(): bool {
      return PluginOneclickRights::canOperate(self::getProfileRights());
   }

   /**
    * Admin may manage templates and group assignments.
    */
   static function canAdminister(): bool {
      return PluginOneclickRights::canAdminister(self::getProfileRights());
   }

   /**
    * Drop any legacy per-session rights cache (rights are read from DB).
    */
   static function clearRightsCache(): void {
      unset($_SESSION['glpi_plugin_oneclick_rights']);
   }

   /**
    * Current profile's stored OneClick rights bitmask.
    */
   static function getProfileRights(): int {
      global $DB;

      if (!isset($_SESSION['glpiactiveprofile']['id'])) {
         return 0;
      }

      $iterator = $DB->request([
         'FROM'  => 'glpi_plugin_oneclick_profiles',
         'WHERE' => ['profiles_id' => $_SESSION['glpiactiveprofile']['id']],
         'LIMIT' => 1,
      ]);

      if (count($iterator)) {
         return (int) $iterator->current()['rights'];
      }
      return 0;
   }

   /**
    * Whether the current user may create a ticket from this template.
    */
   static function canCurrentUserUseTemplate(int $templates_id): bool {
      $groups = array_values($_SESSION['glpigroups'] ?? []);
      if (!PluginOneclickRights::mayAttemptCreate(self::getProfileRights(), $templates_id, $groups)) {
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
         'FROM'   => 'glpi_plugin_oneclick_templates AS t',
         'INNER JOIN' => [
            'glpi_plugin_oneclick_templates_groups AS tg' => [
               'ON' => [
                  'tg' => 'plugin_oneclick_templates_id',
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
    * Active templates assigned to the current user's groups and visible in the active entity.
    */
   static function getUsableTemplates() {
      global $DB;

      $groups = array_values($_SESSION['glpigroups'] ?? []);
      if ($groups === []) {
         return $DB->request(['FROM' => 'glpi_plugin_oneclick_templates', 'WHERE' => ['id' => -1]]);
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
         'FROM'     => 'glpi_plugin_oneclick_templates AS t',
         'INNER JOIN' => [
            'glpi_plugin_oneclick_templates_groups AS tg' => [
               'ON' => [
                  'tg' => 'plugin_oneclick_templates_id',
                  't'  => 'id',
               ],
            ],
         ],
         'WHERE' => $where,
         'ORDER' => 't.name',
      ]);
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
      // Template itemtype is admin-managed; operators use the dashboard only.
      return self::canAdminister();
   }

   static function canCreate(): bool {
      return self::canAdminister();
   }

   static function canUpdate(): bool {
      return self::canAdminister();
   }

   static function canDelete(): bool {
      return self::canAdminister();
   }

   static function canPurge(): bool {
      return self::canAdminister();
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
    * Check custom profile right bit (no session cache — changes apply next request).
    *
    * @param int $bit self::RIGHT_OPERATOR or self::RIGHT_ADMIN
    */
   static function hasRight($bit) {
      return PluginOneclickRights::includes(self::getProfileRights(), (int) $bit);
   }

   /**
    * Display form to create/edit template
    */
   function showForm($ID, $options = []) {
      $this->initForm($ID, $options);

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
      echo "<i class='ti ti-eye'></i> " . __('Preview Ticket');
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

      function oneclickFieldText(fieldName) {
         var el = jQuery('[name=\"' + fieldName + '\"]');
         if (el.length === 0) {
            return " . json_encode(__('Not set', 'oneclick')) . ";
         }
         if (el.is('select')) {
            var txt = el.find('option:selected').text();
            if (txt && txt.trim() !== '') {
               return txt;
            }
         }
         var s2 = el.next('.select2-container');
         if (s2.length > 0) {
            var rendered = s2.find('.select2-selection__rendered').text();
            if (rendered && rendered.trim() !== '') {
               return rendered;
            }
         }
         var val = el.val();
         return (val !== undefined && val !== null && String(val).trim() !== '')
            ? String(val)
            : " . json_encode(__('Not set', 'oneclick')) . ";
      }

      function oneclickStripHtml(html) {
         var tmp = document.createElement('div');
         tmp.innerHTML = html || '';
         return tmp.textContent || tmp.innerText || '';
      }

      function oneclickAddPreviewRow(tbody, label, value) {
         var tr = document.createElement('tr');
         var th = document.createElement('th');
         th.textContent = label;
         var td = document.createElement('td');
         td.textContent = value;
         tr.appendChild(th);
         tr.appendChild(td);
         tbody.appendChild(tr);
      }

      function previewTemplate() {
         try {
            if (typeof tinyMCE !== 'undefined') {
               tinyMCE.triggerSave();
            }

            var name = jQuery('[name=\"ticket_name\"]').val() || " . json_encode(__('Not set', 'oneclick')) . ";
            var contentRaw = jQuery('[name=\"ticket_content\"]').val() || '';
            var content = oneclickStripHtml(contentRaw);
            if (!content.trim()) {
               content = " . json_encode(__('Not set', 'oneclick')) . ";
            }

            var h = jQuery('[name=\"duration_hours\"]').val() || 0;
            var m = jQuery('[name=\"duration_minutes\"]').val() || 0;
            var duration = h + ' ' + " . json_encode($js_hour) . " + ' ' + m + ' ' + " . json_encode($js_minute) . ";

            var existing = document.getElementById('oneclick-preview-modal');
            if (existing) {
               existing.remove();
            }

            var overlay = document.createElement('div');
            overlay.id = 'oneclick-preview-modal';
            overlay.className = 'modal fade show';
            overlay.style.display = 'block';
            overlay.style.backgroundColor = 'rgba(0, 0, 0, 0.5)';
            overlay.setAttribute('tabindex', '-1');
            overlay.setAttribute('role', 'dialog');
            overlay.setAttribute('aria-modal', 'true');

            var dialog = document.createElement('div');
            dialog.className = 'modal-dialog modal-lg modal-dialog-scrollable';
            dialog.setAttribute('role', 'document');

            var modalContent = document.createElement('div');
            modalContent.className = 'modal-content';

            var header = document.createElement('div');
            header.className = 'modal-header';
            var title = document.createElement('h5');
            title.className = 'modal-title';
            title.textContent = " . json_encode(__('Ticket Preview', 'oneclick')) . ";
            var closeX = document.createElement('button');
            closeX.type = 'button';
            closeX.className = 'btn-close';
            closeX.setAttribute('aria-label', " . json_encode(__('Close')) . ");
            closeX.addEventListener('click', function() { overlay.remove(); });
            header.appendChild(title);
            header.appendChild(closeX);

            var body = document.createElement('div');
            body.className = 'modal-body';
            var table = document.createElement('table');
            table.className = 'tab_cadre_fixe';
            table.style.width = '100%';
            var tbody = document.createElement('tbody');
            oneclickAddPreviewRow(tbody, " . json_encode(__('Entity')) . ", oneclickFieldText('entities_id'));
            oneclickAddPreviewRow(tbody, " . json_encode(__('Title')) . ", name);
            oneclickAddPreviewRow(tbody, " . json_encode(__('Category')) . ", oneclickFieldText('itilcategories_id'));
            oneclickAddPreviewRow(tbody, " . json_encode(__('Priority')) . ", oneclickFieldText('priority'));
            oneclickAddPreviewRow(tbody, " . json_encode(__('Urgency')) . ", oneclickFieldText('urgency'));
            oneclickAddPreviewRow(tbody, " . json_encode(__('Impact')) . ", oneclickFieldText('impact'));
            oneclickAddPreviewRow(tbody, " . json_encode(__('Type')) . ", oneclickFieldText('type'));
            oneclickAddPreviewRow(tbody, " . json_encode(__('Status')) . ", oneclickFieldText('status'));
            oneclickAddPreviewRow(tbody, " . json_encode(__('Assigned Group')) . ", oneclickFieldText('_groups_id_assign'));
            oneclickAddPreviewRow(tbody, " . json_encode(__('Assigned to')) . ", oneclickFieldText('_users_id_assign'));
            oneclickAddPreviewRow(tbody, " . json_encode(__('Location')) . ", oneclickFieldText('locations_id'));
            oneclickAddPreviewRow(tbody, " . json_encode(__('Duration')) . ", duration);
            oneclickAddPreviewRow(tbody, " . json_encode(__('Description')) . ", content);
            table.appendChild(tbody);
            body.appendChild(table);

            var footer = document.createElement('div');
            footer.className = 'modal-footer';
            var closeBtn = document.createElement('button');
            closeBtn.type = 'button';
            closeBtn.className = 'btn btn-secondary';
            closeBtn.textContent = " . json_encode(__('Close')) . ";
            closeBtn.addEventListener('click', function() { overlay.remove(); });
            footer.appendChild(closeBtn);

            modalContent.appendChild(header);
            modalContent.appendChild(body);
            modalContent.appendChild(footer);
            dialog.appendChild(modalContent);
            overlay.appendChild(dialog);
            overlay.addEventListener('click', function(e) {
               if (e.target === overlay) {
                  overlay.remove();
               }
            });
            document.body.appendChild(overlay);
         } catch (e) {
            alert(" . json_encode(__('Preview error', 'oneclick')) . " + ': ' + e.message);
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

   function post_addItem() {
      PluginOneclickAudit::logEvent(PluginOneclickAudit::ACTION_TEMPLATE_ADD, (int) $this->fields['id']);
   }

   function post_updateItem($history = true) {
      PluginOneclickAudit::logEvent(PluginOneclickAudit::ACTION_TEMPLATE_UPDATE, (int) $this->fields['id']);
   }

   function post_deleteItem() {
      PluginOneclickAudit::logEvent(PluginOneclickAudit::ACTION_TEMPLATE_DELETE, (int) $this->fields['id']);
   }

   function post_purgeItem() {
      PluginOneclickAudit::logEvent(PluginOneclickAudit::ACTION_TEMPLATE_DELETE, (int) $this->fields['id']);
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
           echo "<tr><td>" . htmlspecialchars($data['name'], ENT_QUOTES, 'UTF-8') . "</td></tr>";
       }
       echo "</table></div>";
   }

}
