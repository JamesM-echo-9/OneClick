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

/**
 * Lightweight audit log for template management and one-click ticket creation.
 */
class PluginOneclickAudit extends CommonDBTM {

   public const ACTION_TEMPLATE_ADD    = 'template_add';
   public const ACTION_TEMPLATE_UPDATE = 'template_update';
   public const ACTION_TEMPLATE_DELETE = 'template_delete';
   public const ACTION_TICKET_CREATE   = 'ticket_create';
   public const ACTION_CHANGE_TEMPLATE_ADD    = 'change_template_add';
   public const ACTION_CHANGE_TEMPLATE_UPDATE = 'change_template_update';
   public const ACTION_CHANGE_TEMPLATE_DELETE = 'change_template_delete';
   public const ACTION_CHANGE_CREATE          = 'change_create';

   static function getTypeName($nb = 0) {
      return _n('OneClick audit', 'OneClick audits', $nb, 'oneclick');
   }

   static function getTable($classname = null) {
      return 'glpi_plugin_oneclick_audits';
   }

   static function canView(): bool {
      return PluginOneclickTemplate::canAdminister();
   }

   static function canCreate(): bool {
      // Rows are written by the plugin only.
      return false;
   }

   static function canUpdate(): bool {
      return false;
   }

   static function canDelete(): bool {
      return PluginOneclickTemplate::canAdminister();
   }

   static function canPurge(): bool {
      return PluginOneclickTemplate::canAdminister();
   }

   /**
    * Record an audit event. Never stores ticket body / template JSON.
    */
   static function logEvent(string $action, int $templates_id = 0, int $items_id = 0): void {
      global $DB;

      if (!$DB->tableExists(self::getTable())) {
         return;
      }

      $DB->insert(self::getTable(), [
         'date_creation'                 => $_SESSION['glpi_currenttime'] ?? date('Y-m-d H:i:s'),
         'users_id'                      => (int) Session::getLoginUserID(),
         'action'                        => $action,
         'plugin_oneclick_templates_id'  => $templates_id,
         'items_id'                      => $items_id,
      ]);
   }

   function getTabNameForItem(CommonGLPI $item, $withtemplate = 0) {
      if ($item instanceof PluginOneclickTemplate && $item->getID() > 0
          && PluginOneclickTemplate::canAdminister()) {
         $count = countElementsInTable(self::getTable(), [
            'plugin_oneclick_templates_id' => $item->getID(),
         ]);
         return self::createTabEntry(self::getTypeName(Session::getPluralNumber()), $count);
      }
      return '';
   }

   static function displayTabContentForItem(CommonGLPI $item, $tabnum = 1, $withtemplate = 0) {
      if ($item instanceof PluginOneclickTemplate) {
         self::showForTemplate($item);
      }
      return true;
   }

   static function showForTemplate(PluginOneclickTemplate $template): void {
      global $DB;

      if (!PluginOneclickTemplate::canAdminister()) {
         return;
      }

      $iterator = $DB->request([
         'FROM'  => self::getTable(),
         'WHERE' => ['plugin_oneclick_templates_id' => $template->getID()],
         'ORDER' => 'date_creation DESC',
         'LIMIT' => 100,
      ]);

      echo "<div class='spaced'>";
      echo "<table class='tab_cadre_fixe'>";
      echo "<caption class='visually-hidden'>" . htmlspecialchars(self::getTypeName(Session::getPluralNumber()), ENT_QUOTES, 'UTF-8') . "</caption>";
      echo "<tr>";
      echo "<th scope='col'>" . __('Date') . "</th>";
      echo "<th scope='col'>" . __('User') . "</th>";
      echo "<th scope='col'>" . __('Action') . "</th>";
      echo "<th scope='col'>" . __('Ticket') . "</th>";
      echo "</tr>";

      if (count($iterator) === 0) {
         echo "<tr class='tab_bg_1'><td colspan='4' class='center'>" . __('No audit entries', 'oneclick') . "</td></tr>";
      }

      foreach ($iterator as $row) {
         echo "<tr class='tab_bg_1'>";
         echo "<td>" . htmlspecialchars((string) $row['date_creation'], ENT_QUOTES, 'UTF-8') . "</td>";
         echo "<td>" . getUserName((int) $row['users_id']) . "</td>";
         echo "<td>" . htmlspecialchars(self::getActionLabel($row['action']), ENT_QUOTES, 'UTF-8') . "</td>";
         echo "<td>";
         if (in_array($row['action'], [self::ACTION_TICKET_CREATE, self::ACTION_CHANGE_CREATE], true)
             && (int) $row['items_id'] > 0) {
            if ($row['action'] === self::ACTION_CHANGE_CREATE) {
               echo "<a href='" . Change::getFormURLWithID((int) $row['items_id']) . "'>";
            } else {
               echo "<a href='" . Ticket::getFormURLWithID((int) $row['items_id']) . "'>";
            }
            echo (int) $row['items_id'];
            echo "</a>";
         } else {
            echo "-";
         }
         echo "</td></tr>";
      }

      echo "</table></div>";
   }

   static function getActionLabel(string $action): string {
      switch ($action) {
         case self::ACTION_TEMPLATE_ADD:
            return __('Template created', 'oneclick');
         case self::ACTION_TEMPLATE_UPDATE:
            return __('Template updated', 'oneclick');
         case self::ACTION_TEMPLATE_DELETE:
            return __('Template deleted', 'oneclick');
         case self::ACTION_TICKET_CREATE:
            return __('Ticket created from template', 'oneclick');
         case self::ACTION_CHANGE_TEMPLATE_ADD:
            return __('Change template created', 'oneclick');
         case self::ACTION_CHANGE_TEMPLATE_UPDATE:
            return __('Change template updated', 'oneclick');
         case self::ACTION_CHANGE_TEMPLATE_DELETE:
            return __('Change template deleted', 'oneclick');
         case self::ACTION_CHANGE_CREATE:
            return __('Change created from template', 'oneclick');
         default:
            return $action;
      }
   }
}
