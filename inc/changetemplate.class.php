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
    public static function getTable($relative = false)
    {
        return 'glpi_plugin_oneclick_changetemplates';
    }

    public static $rightname = 'plugin_oneclick';

    public static function getTypeName($nb = 0)
    {
        return __('OneClick Change Templates', 'oneclick');
    }

    public static function getIcon()
    {
        return 'ti ti-refresh';
    }

    public function getTabNameForItem(CommonGLPI $item, $withtemplate = 0)
    {
        if ($item->getType() == 'Group' && PluginOneclickTemplate::canAdminister()) {
            return __('OneClick Change Templates', 'oneclick');
        }
        return '';
    }

    public static function getMenuName()
    {
        return __('Change Templates', 'oneclick');
    }

    public function getRawSearchOptions()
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

    public static function displayTabContentForItem(CommonGLPI $item, $tabnum = 1, $withtemplate = 0)
    {
        if ($item->getType() == 'Group' && $item instanceof Group && PluginOneclickTemplate::canAdminister()) {
            self::showGroupTemplates($item);
        }
        return true;
    }

   /**
    * Check custom right
    * @param int $min_right (1 = Operator, 2 = Admin)
    */
    public static function hasRight($min_right)
    {
        return PluginOneclickTemplate::hasRight($min_right);
    }

    public static function canView(): bool
    {
       // Change template itemtype is admin-managed; operators use the dashboard only.
        return PluginOneclickTemplate::canAdminister();
    }

    public static function canCreate(): bool
    {
        return PluginOneclickTemplate::canAdminister();
    }

    public static function canUpdate(): bool
    {
        return PluginOneclickTemplate::canAdminister();
    }

    public static function canDelete(): bool
    {
        return PluginOneclickTemplate::canAdminister();
    }

    public static function canPurge(): bool
    {
        return PluginOneclickTemplate::canAdminister();
    }

   /**
    * Whether the current user may create a Change from this template.
    */
    public static function canCurrentUserUseTemplate(int $templates_id): bool
    {
        $groups = array_values($_SESSION['glpigroups'] ?? []);
        if (
            !PluginOneclickRights::mayAttemptCreate(
                PluginOneclickTemplate::getProfileRights(),
                $templates_id,
                $groups
            )
        ) {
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
    public static function getUsableTemplates()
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

    public function getSpecificMassiveActions($checkitem = null): array
    {
        $actions = parent::getSpecificMassiveActions($checkitem);

        if (self::canDelete()) {
            $actions[__CLASS__ . MassiveAction::CLASS_ACTION_SEPARATOR . 'delete'] = _x('button', 'Delete permanently');
        }

        return $actions;
    }

    public static function processMassiveActionsForOneItemtype(MassiveAction $ma, CommonDBTM $item, array $ids)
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

    public function prepareInputForAdd($input)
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
            $input['actiontime'] = PluginOneclickTemplate::actiontimeFromDuration(
                $input['duration_hours'] ?? 0,
                $input['duration_minutes'] ?? 0
            );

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

    public function prepareInputForUpdate($input)
    {
        return $this->prepareInputForAdd($input);
    }

    public function post_addItem()
    {
        PluginOneclickAudit::logEvent(PluginOneclickAudit::ACTION_CHANGE_TEMPLATE_ADD, (int) $this->fields['id']);
    }

    public function post_updateItem($history = true)
    {
        PluginOneclickAudit::logEvent(PluginOneclickAudit::ACTION_CHANGE_TEMPLATE_UPDATE, (int) $this->fields['id']);
    }

    public function post_deleteItem()
    {
        PluginOneclickAudit::logEvent(PluginOneclickAudit::ACTION_CHANGE_TEMPLATE_DELETE, (int) $this->fields['id']);
    }

    public function post_purgeItem()
    {
        PluginOneclickAudit::logEvent(PluginOneclickAudit::ACTION_CHANGE_TEMPLATE_DELETE, (int) $this->fields['id']);
    }

    public static function showGroupTemplates(Group $group)
    {
        global $DB;

        if (!PluginOneclickTemplate::canAdminister()) {
            return;
        }

        $names = [];
        $where = ['tg.groups_id' => $group->getID()];
        $entity_crit = getEntitiesRestrictCriteria('t', 'entities_id', '', true);
        if (!empty($entity_crit)) {
            $where[] = $entity_crit;
        }

        $iterator = $DB->request([
         'SELECT'   => 't.name',
         'DISTINCT' => true,
         'FROM'     => 'glpi_plugin_oneclick_changetemplategroups AS tg',
         'INNER JOIN' => [
            'glpi_plugin_oneclick_changetemplates AS t' => [
               'ON' => ['tg' => 'plugin_oneclick_changetemplates_id', 't' => 'id'],
            ],
         ],
         'WHERE' => $where,
        ]);
        foreach ($iterator as $data) {
            $names[] = $data['name'];
        }

        PluginOneclickView::display('group_templates.html.twig', [
         'heading' => __('Assigned OneClick Change Templates', 'oneclick'),
         'names'   => $names,
        ]);
    }

   /**
    * Display form to create/edit Change template
    */
    public function showForm($ID, $options = [])
    {
        $ID = (int) $ID;
        $this->initForm($ID, $options);

       // Decode existing content if editing
        $content_data = [];
        if (!empty($this->fields['content'])) {
            $content_data = json_decode($this->fields['content'], true) ?: [];
        }

        $source_data = [];
        $formDump = PluginOneclickView::takeFormDump('plugin_oneclick_change_dump', (int) $this->getID());
        if (isset($_POST['change_name'])) {
            $source_data = $_POST;
        } elseif ($formDump !== []) {
            $source_data = $formDump;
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
            $content_data['actiontime'] = PluginOneclickTemplate::actiontimeFromDuration(
                $source_data['duration_hours'] ?? 0,
                $source_data['duration_minutes'] ?? 0
            );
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

        $actiontime = $content_data['actiontime'] ?? 0;
        $hours = (int) floor($actiontime / 60);
        $minutes = (int) ($actiontime % 60);

        PluginOneclickView::display('change_template_form_fields.html.twig', [
         'name_input' => PluginOneclickView::capture(function () {
            echo Html::input('name', ['value' => $this->fields['name'], 'size' => 50]);
         }),
         'entity_dropdown' => PluginOneclickView::capture(function () {
            Entity::dropdown([
               'name'      => 'entities_id',
               'value'     => $this->fields['entities_id'],
               'entity'    => $_SESSION['glpiactiveentities'],
               'on_change' => 'this.form.submit()',
            ]);
         }),
         'recursive_dropdown' => PluginOneclickView::capture(function () {
            Dropdown::showYesNo('is_recursive', $this->fields['is_recursive']);
         }),
         'active_dropdown' => PluginOneclickView::capture(function () {
            Dropdown::showYesNo('is_active', $this->fields['is_active']);
         }),
         'category_dropdown' => PluginOneclickView::capture(function () use ($content_data) {
            ITILCategory::dropdown([
               'name'   => 'itilcategories_id',
               'value'  => $content_data['itilcategories_id'] ?? 0,
               'entity' => $this->fields['entities_id'],
            ]);
         }),
         'priority_dropdown' => PluginOneclickView::capture(static function () use ($content_data) {
            Change::dropdownPriority([
               'name'  => 'priority',
               'value' => $content_data['priority'] ?? 3,
            ]);
         }),
         'duration_hours' => PluginOneclickView::capture(static function () use ($hours) {
            Dropdown::showNumber('duration_hours', [
               'value' => $hours,
               'min'   => 0,
               'max'   => 24,
               'step'  => 1,
            ]);
         }),
         'duration_minutes' => PluginOneclickView::capture(static function () use ($minutes) {
            Dropdown::showNumber('duration_minutes', [
               'value' => $minutes,
               'min'   => 0,
               'max'   => 59,
               'step'  => 1,
            ]);
         }),
         'user_dropdown' => PluginOneclickView::capture(function () use ($content_data) {
            User::dropdown([
               'name'   => '_users_id_assign',
               'value'  => $content_data['_users_id_assign'] ?? 0,
               'right'  => 'own_ticket',
               'entity' => $this->fields['entities_id'],
            ]);
         }),
         'change_name_input' => PluginOneclickView::capture(static function () use ($content_data) {
            echo Html::input('change_name', [
               'value' => $content_data['name'] ?? '',
               'size'  => 80,
            ]);
         }),
         'change_content' => PluginOneclickView::capture(static function () use ($content_data) {
            Html::textarea([
               'name'            => 'change_content',
               'value'           => $content_data['content'] ?? '',
               'cols'            => 80,
               'rows'            => 6,
               'enable_richtext' => true,
            ]);
         }),
         'impactcontent' => PluginOneclickView::capture(static function () use ($content_data) {
            Html::textarea([
               'name'            => 'impactcontent',
               'value'           => $content_data['impactcontent'] ?? '',
               'cols'            => 80,
               'rows'            => 4,
               'enable_richtext' => true,
            ]);
         }),
         'controlistcontent' => PluginOneclickView::capture(static function () use ($content_data) {
            Html::textarea([
               'name'            => 'controlistcontent',
               'value'           => $content_data['controlistcontent'] ?? '',
               'cols'            => 80,
               'rows'            => 4,
               'enable_richtext' => true,
            ]);
         }),
         'rolloutplancontent' => PluginOneclickView::capture(static function () use ($content_data) {
            Html::textarea([
               'name'            => 'rolloutplancontent',
               'value'           => $content_data['rolloutplancontent'] ?? '',
               'cols'            => 80,
               'rows'            => 4,
               'enable_richtext' => true,
            ]);
         }),
         'backoutplancontent' => PluginOneclickView::capture(static function () use ($content_data) {
            Html::textarea([
               'name'            => 'backoutplancontent',
               'value'           => $content_data['backoutplancontent'] ?? '',
               'cols'            => 80,
               'rows'            => 4,
               'enable_richtext' => true,
            ]);
         }),
         'checklistcontent' => PluginOneclickView::capture(static function () use ($content_data) {
            Html::textarea([
               'name'            => 'checklistcontent',
               'value'           => $content_data['checklistcontent'] ?? '',
               'cols'            => 80,
               'rows'            => 4,
               'enable_richtext' => false,
            ]);
         }),
         'urgency_dropdown' => PluginOneclickView::capture(static function () use ($content_data) {
            Change::dropdownUrgency([
               'name'  => 'urgency',
               'value' => $content_data['urgency'] ?? 3,
            ]);
         }),
         'impact_dropdown' => PluginOneclickView::capture(static function () use ($content_data) {
            Change::dropdownImpact([
               'name'  => 'impact',
               'value' => $content_data['impact'] ?? 3,
            ]);
         }),
         'status_dropdown' => PluginOneclickView::capture(static function () use ($content_data) {
            Change::dropdownStatus([
               'name'  => 'status',
               'value' => $content_data['status'] ?? Change::ACCEPTED,
            ]);
         }),
         'group_dropdown' => PluginOneclickView::capture(function () use ($content_data) {
            Group::dropdown([
               'name'      => '_groups_id_assign',
               'value'     => $content_data['_groups_id_assign'] ?? 0,
               'entity'    => $this->fields['entities_id'],
               'condition' => ['is_assign' => 1],
            ]);
         }),
         'location_dropdown' => PluginOneclickView::capture(function () use ($content_data) {
            Location::dropdown([
               'name'   => 'locations_id',
               'value'  => $content_data['locations_id'] ?? 0,
               'entity' => $this->fields['entities_id'],
            ]);
         }),
         'js_url' => Plugin::getWebDir('oneclick') . '/js/change_form.js',
         'preview_labels' => [
            'not_set'          => __('Not set', 'oneclick'),
            'hour'             => _x('duration', 'hour'),
            'minute'           => _x('duration', 'minute'),
            'preview_title'    => __('Change Preview', 'oneclick'),
            'close'            => __('Close'),
            'preview_error'    => __('Preview error', 'oneclick'),
            'entity'           => __('Entity'),
            'title'            => __('Title'),
            'category'         => __('Category'),
            'priority'         => __('Priority'),
            'urgency'          => __('Urgency'),
            'impact'           => __('Impact'),
            'status'           => __('Status'),
            'assigned_group'   => __('Assigned Group', 'oneclick'),
            'assigned_user'    => __('Assigned User', 'oneclick'),
            'location'         => __('Location'),
            'duration'         => __('Duration'),
            'description'      => __('Description'),
            'impact_analysis'  => __('Impact Analysis'),
            'control_list'     => __('Control list'),
            'deployment_plan'  => __('Deployment plan'),
            'backup_plan'      => __('Backup plan'),
            'checklist'        => __('Checklist', 'oneclick'),
         ],
        ]);

        if ($ID <= 0) {
            $options['add'] = true;
        } else {
            $options['update'] = true;
        }
        $this->showFormButtons($options);
        return true;
    }
}
