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

   static function getTable($relative = false)
   {
      return 'glpi_plugin_oneclick_changetemplategroups';
   }

   // From CommonDBRelation
   static public $itemtype_1 = 'PluginOneclickChangeTemplate';
   static public $items_id_1 = 'plugin_oneclick_changetemplates_id';
   static public $itemtype_2 = 'Group';
   static public $items_id_2 = 'groups_id';

   function getTabNameForItem(CommonGLPI $item, $withtemplate = 0)
   {
      if ($item->getType() == 'PluginOneclickChangeTemplate') {
         return _n('Group', 'Groups', Session::getPluralNumber());
      }
      return '';
   }

   static function displayTabContentForItem(CommonGLPI $item, $tabnum = 1, $withtemplate = 0)
   {
      if ($item->getType() == 'PluginOneclickChangeTemplate' && $item instanceof PluginOneclickChangeTemplate) {
         self::showForChangeTemplate($item);
      }
      return true;
   }

   static function showForChangeTemplate(PluginOneclickChangeTemplate $template)
   {
      global $DB;

      $ID = $template->getID();
      if (!$template->can($ID, READ)) {
         return false;
      }

      $canedit = $template->can($ID, UPDATE);

      if ($canedit) {
         echo "<div class='firstbloc'>";
         echo "<form name='form' method='post' action='pluginoneclicktemplatechangegroup.form.php'>";
         echo "<table class='tab_cadre_fixe'>";
         echo "<tr class='tab_bg_1'><th colspan='2'>" . __('Assign a group or groups who can use this template', 'oneclick') . "</th></tr>";
         echo "<tr class='tab_bg_2'><td>";
         Group::dropdown(['name' => 'groups_id', 'entity' => $template->fields['entities_id']]);
         echo "</td><td>";
         echo "<input type='submit' name='add' value=\"" . _sx('button', 'Add') . "\" class='btn btn-primary'>";
         echo "<input type='hidden' name='plugin_oneclick_changetemplates_id' value='$ID'>";
         echo "</td></tr></table>";
         Html::closeForm();
         echo "</div>";
      }

      $iterator = $DB->request([
         'SELECT' => [
            'glpi_plugin_oneclick_changetemplategroups.id',
            'glpi_groups.name'
         ],
         'FROM' => 'glpi_plugin_oneclick_changetemplategroups',
         'INNER JOIN' => [
            'glpi_groups' => [
               'ON' => [
                  'glpi_plugin_oneclick_changetemplategroups' => 'groups_id',
                  'glpi_groups' => 'id'
               ]
            ]
         ],
         'WHERE' => ['plugin_oneclick_changetemplates_id' => $ID]
      ]);

      echo "<div class='spaced'>";
      echo "<table class='tab_cadre_fixe'>";
      echo "<tr><th colspan='" . ($canedit ? 2 : 1) . "'>" . __('Assigned groups') . "</th></tr>";

      if (count($iterator)) {
         foreach ($iterator as $data) {
            echo "<tr class='tab_bg_1'>";
            echo "<td>" . $data['name'] . "</td>";
            if ($canedit) {
               echo "<td class='center' width='20'>";
               Html::showSimpleForm(
                  'pluginoneclicktemplatechangegroup.form.php',
                  'delete',
                  _x('button', 'Delete'),
                  ['id' => $data['id']],
                  'ti-trash'
               );
               echo "</td>";
            }
            echo "</tr>";
         }
      } else {
         echo "<tr><td colspan='2' class='center'>" . __('No item found') . "</td></tr>";
      }
      echo "</table></div>";
   }
}
