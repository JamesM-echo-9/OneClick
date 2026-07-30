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

class PluginOneclickChangeTemplateGroup extends CommonDBRelation
{
    public static function getTable($relative = false)
    {
        return 'glpi_plugin_oneclick_changetemplategroups';
    }

   // From CommonDBRelation
    public static $itemtype_1 = 'PluginOneclickChangeTemplate';
    public static $items_id_1 = 'plugin_oneclick_changetemplates_id';
    public static $itemtype_2 = 'Group';
    public static $items_id_2 = 'groups_id';

    public function getTabNameForItem(CommonGLPI $item, $withtemplate = 0)
    {
        if ($item->getType() == 'PluginOneclickChangeTemplate') {
            return _n('Group', 'Groups', Session::getPluralNumber());
        }
        return '';
    }

    public static function displayTabContentForItem(CommonGLPI $item, $tabnum = 1, $withtemplate = 0)
    {
        if ($item->getType() == 'PluginOneclickChangeTemplate' && $item instanceof PluginOneclickChangeTemplate) {
            self::showForChangeTemplate($item);
        }
        return true;
    }

    public static function showForChangeTemplate(PluginOneclickChangeTemplate $template)
    {
        global $DB;

        $ID = $template->getID();
        if (!$template->can($ID, READ)) {
            return false;
        }

        $canedit = $template->can($ID, UPDATE);

        $iterator = $DB->request([
         'SELECT' => [
            'tg.id',
            'g.name',
         ],
         'FROM' => 'glpi_plugin_oneclick_changetemplategroups AS tg',
         'INNER JOIN' => [
            'glpi_groups AS g' => [
               'ON' => [
                  'tg' => 'groups_id',
                  'g'  => 'id',
               ],
            ],
         ],
         'WHERE' => ['tg.plugin_oneclick_changetemplates_id' => $ID],
        ]);

        $groups = [];
        foreach ($iterator as $data) {
            $groups[] = [
            'name'        => $data['name'],
            'delete_form' => $canedit
               ? PluginOneclickView::capture(static function () use ($data) {
                  Html::showSimpleForm(
                      'pluginoneclicktemplatechangegroup.form.php',
                      'delete',
                      _x('button', 'Delete'),
                      ['id' => $data['id']],
                      'ti-trash'
                  );
               })
               : '',
            ];
        }

        PluginOneclickView::display('template_groups.html.twig', [
         'can_edit'          => $canedit,
         'form_action'       => 'pluginoneclicktemplatechangegroup.form.php',
         'template_id'       => $ID,
         'template_id_field' => 'plugin_oneclick_changetemplates_id',
         'csrf_token'        => Session::getNewCSRFToken(),
         'add_label'         => _sx('button', 'Add'),
         'group_dropdown'    => PluginOneclickView::capture(static function () use ($template) {
            Group::dropdown(['name' => 'groups_id', 'entity' => $template->fields['entities_id']]);
         }),
         'groups'            => $groups,
        ]);
    }
}
