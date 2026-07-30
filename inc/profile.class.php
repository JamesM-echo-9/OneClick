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

class PluginOneclickProfile extends CommonDBTM {

   static function canCreate(): bool {
      return Session::haveRight('profile', UPDATE);
   }

   static function canUpdate(): bool {
      return Session::haveRight('profile', UPDATE);
   }

   static function canView(): bool {
      return Session::haveRight('profile', READ);
   }

   function getTabNameForItem(CommonGLPI $item, $withtemplate = 0) {
      if ($item->getType() == 'Profile') {
         return __('OneClick', 'oneclick');
      }
      return '';
   }

   static function displayTabContentForItem(CommonGLPI $item, $tabnum = 1, $withtemplate = 0) {
      if ($item->getType() == 'Profile') {
         self::showRightsForm($item);
      }
      return true;
   }

   static function showRightsForm(Profile $profile) {
      global $DB;
      
      $ID = $profile->getID();
      $can_edit = Session::haveRight('profile', UPDATE);
      
      // Get current rights
      $rights = 0;
      $iterator = $DB->request([
          'FROM' => 'glpi_plugin_oneclick_profiles',
          'WHERE' => ['profiles_id' => $ID]
      ]);
      
      $row_id = 0;
      if (count($iterator)) {
          $data = $iterator->current();
          $rights = $data['rights'];
          $row_id = $data['id'];
      }
      
      echo "<form action='" . Toolbox::getItemTypeFormURL(__CLASS__) . "' method='post'>";
      echo "<div class='spaced'>";
      echo "<table class='tab_cadre_fixe'>";
      echo "<tr><th colspan='2'>" . __('OneClick Configuration', 'oneclick') . "</th></tr>";
      
      echo "<tr class='tab_bg_2'>";
      echo "<td>" . __('Access OneClick (Operator)', 'oneclick') . "</td>";
      echo "<td>";
      Dropdown::showYesNo('right_operator', ($rights & PluginOneclickTemplate::RIGHT_OPERATOR));
      echo "</td></tr>";
      
      echo "<tr class='tab_bg_2'>";
      echo "<td>" . __('Admin OneClick', 'oneclick') . "</td>";
      echo "<td>";
      Dropdown::showYesNo('right_admin', ($rights & PluginOneclickTemplate::RIGHT_ADMIN) ? 1 : 0);
      echo "</td></tr>";
      
      if ($can_edit) {
          echo "<tr class='tab_bg_2'>";
          echo "<td colspan='2' class='center'>";
          echo Html::hidden('profiles_id', ['value' => $ID]);
          if ($row_id > 0) {
              echo Html::hidden('id', ['value' => $row_id]);
              echo Html::submit(_sx('button', 'Save'), ['name' => 'update']);
          } else {
              echo Html::submit(_sx('button', 'Add'), ['name' => 'add']);
          }
          echo "</td></tr>";
      }
      
      echo "</table></div>";
      Html::closeForm();
   }
   
   function prepareInputForAdd($input) {
       $rights = 0;
       if (isset($input['right_operator']) && $input['right_operator']) {
          $rights += PluginOneclickTemplate::RIGHT_OPERATOR;
       }
       if (isset($input['right_admin']) && $input['right_admin']) {
          $rights += PluginOneclickTemplate::RIGHT_ADMIN;
       }
       $input['rights'] = $rights;
       return $input;
   }

   function prepareInputForUpdate($input) {
       return $this->prepareInputForAdd($input);
   }

   function post_addItem() {
      PluginOneclickTemplate::clearRightsCache();
   }

   function post_updateItem($history = true) {
      PluginOneclickTemplate::clearRightsCache();
   }

}
