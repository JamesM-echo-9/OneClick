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

class PluginOneclickTemplateGroup extends CommonDBRelation {

   static public $itemtype_1 = 'PluginOneclickTemplate';
   static public $items_id_1 = 'plugin_oneclick_templates_id';
   static public $itemtype_2 = 'Group';
   static public $items_id_2 = 'groups_id';

   static function getTable($classname = null) {
      return 'glpi_plugin_oneclick_templates_groups';
   }

   static function getTypeName($nb = 0) {
      return _n('Group', 'Groups', $nb);
   }

   function getTabNameForItem(CommonGLPI $item, $withtemplate = 0) {
      if ($item->getType() == 'PluginOneclickTemplate') {
         return _n('Group', 'Groups', 2);
      }
      return '';
   }

   static function displayTabContentForItem(CommonGLPI $item, $tabnum = 1, $withtemplate = 0) {
      if ($item->getType() == 'PluginOneclickTemplate') {
         self::showForTemplate($item);
      }
      return true;
   }

   static function showForTemplate($item) {
      global $DB;

      $ID = $item->getID();
      $can_edit = $item->can($ID, UPDATE);

      echo "<div class='spaced'>";
      if ($can_edit) {
         echo "<form method='post' action='" . Toolbox::getItemTypeFormURL(__CLASS__) . "'>";
         echo "<table class='tab_cadre_fixe'>";
         echo "<tr class='tab_bg_1'>";
         echo "<th colspan='2'>" . __('Add a Group') . "</th>";
         echo "</tr>";
         echo "<tr class='tab_bg_2'>";
         echo "<td>";
         Dropdown::show('Group'); // Allow selecting any group visible to user
         echo "</td>";
         echo "<td class='center'>";
         echo Html::hidden('plugin_oneclick_templates_id', ['value' => $ID]);
         echo Html::submit(_sx('button', 'Add'), ['name' => 'add']);
         echo "</td>";
         echo "</tr>";
         echo "</table>";
         Html::closeForm();
      }

      echo "<table class='tab_cadre_fixe'>";
      echo "<tr><th>" . __('Group') . "</th><th>" . __('Action') . "</th></tr>";

      $iterator = $DB->request([
         'SELECT' => ['glpi_groups.name', 'glpi_plugin_oneclick_templates_groups.id'],
         'FROM' => 'glpi_plugin_oneclick_templates_groups',
         'INNER JOIN' => [
            'glpi_groups' => [
               'ON' => ['glpi_plugin_oneclick_templates_groups' => 'groups_id', 'glpi_groups' => 'id']
            ]
         ],
         'WHERE' => ['plugin_oneclick_templates_id' => $ID]
      ]);

      foreach ($iterator as $data) {
         echo "<tr class='tab_bg_1'>";
         echo "<td>" . $data['name'] . "</td>";
         echo "<td>";
         if ($can_edit) {
            Html::showSimpleForm(Toolbox::getItemTypeFormURL(__CLASS__), 'purge', __('Delete'), ['id' => $data['id']]);
         }
         echo "</td>";
         echo "</tr>";
      }

      echo "</table></div>";
   }

}
