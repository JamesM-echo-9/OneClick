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

class PluginOneclickTemplateGroup extends CommonDBRelation
{
    public static $itemtype_1 = 'PluginOneclickTemplate';
    public static $items_id_1 = 'plugin_oneclick_templates_id';
    public static $itemtype_2 = 'Group';
    public static $items_id_2 = 'groups_id';

    public static function getTable($classname = null)
    {
        return 'glpi_plugin_oneclick_templates_groups';
    }

    public static function getTypeName($nb = 0)
    {
        return _n('Group', 'Groups', $nb);
    }

    public function getTabNameForItem(CommonGLPI $item, $withtemplate = 0)
    {
        if ($item->getType() == 'PluginOneclickTemplate') {
            return _n('Group', 'Groups', 2);
        }
        return '';
    }

    public static function displayTabContentForItem(CommonGLPI $item, $tabnum = 1, $withtemplate = 0)
    {
        if ($item->getType() == 'PluginOneclickTemplate') {
            self::showForTemplate($item);
        }
        return true;
    }

    public static function showForTemplate($item)
    {
        global $DB;

        $ID = $item->getID();
        $can_edit = $item->can($ID, UPDATE);

        $iterator = $DB->request([
         'SELECT' => [
            'tg.id',
            'g.name',
         ],
         'FROM' => 'glpi_plugin_oneclick_templates_groups AS tg',
         'INNER JOIN' => [
            'glpi_groups AS g' => [
               'ON' => ['tg' => 'groups_id', 'g' => 'id'],
            ],
         ],
         'WHERE' => ['tg.plugin_oneclick_templates_id' => $ID],
        ]);

        $groups = [];
        foreach ($iterator as $data) {
            $groups[] = [
            'name'        => $data['name'],
            'delete_form' => $can_edit
               ? PluginOneclickView::capture(static function () use ($data) {
                  Html::showSimpleForm(
                      'pluginoneclicktemplategroup.form.php',
                      'purge',
                      _x('button', 'Delete'),
                      ['id' => $data['id']],
                      'ti-trash'
                  );
               })
               : '',
            ];
        }

        PluginOneclickView::display('template_groups.html.twig', [
         'can_edit'          => $can_edit,
         'form_action'       => 'pluginoneclicktemplategroup.form.php',
         'template_id'       => $ID,
         'template_id_field' => 'plugin_oneclick_templates_id',
         'csrf_token'        => Session::getNewCSRFToken(),
         'add_label'         => _sx('button', 'Add'),
         'group_dropdown'    => PluginOneclickView::capture(static function () use ($item) {
            Group::dropdown(['name' => 'groups_id', 'entity' => $item->fields['entities_id']]);
         }),
         'groups'            => $groups,
        ]);
    }
}
