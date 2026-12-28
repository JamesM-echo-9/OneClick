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
class PluginOneclickAudit extends CommonDBTM
{
    public static string $rightname = 'plugin_oneclick';
    public const ACTION_TEMPLATE_ADD    = 'template_add';
    public const ACTION_TEMPLATE_UPDATE = 'template_update';
    public const ACTION_TEMPLATE_DELETE = 'template_delete';
    public const ACTION_TICKET_CREATE   = 'ticket_create';
    public const ACTION_CHANGE_TEMPLATE_ADD    = 'change_template_add';
    public const ACTION_CHANGE_TEMPLATE_UPDATE = 'change_template_update';
    public const ACTION_CHANGE_TEMPLATE_DELETE = 'change_template_delete';
    public const ACTION_CHANGE_CREATE          = 'change_create';

    public static function getTypeName($nb = 0)
    {
        return _n('OneClick audit', 'OneClick audits', $nb, 'oneclick');
    }

    public static function getTable($classname = null)
    {
        return 'glpi_plugin_oneclick_audits';
    }

    public static function canView(): bool
    {
        return PluginOneclickTemplate::canAdminister();
    }

    public static function canCreate(): bool
    {
       // Rows are written by the plugin only.
        return false;
    }

    public static function canUpdate(): bool
    {
        return false;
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
    * Record an audit event. Never stores ticket body / template JSON.
    */
    public static function logEvent(string $action, int $templates_id = 0, int $items_id = 0): void
    {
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

    public function getTabNameForItem(CommonGLPI $item, $withtemplate = 0)
    {
        if (
            $item instanceof PluginOneclickTemplate && $item->getID() > 0
            && PluginOneclickTemplate::canAdminister()
        ) {
            $count = countElementsInTable(self::getTable(), [
            'plugin_oneclick_templates_id' => $item->getID(),
            ]);
            return self::createTabEntry(self::getTypeName(Session::getPluralNumber()), $count);
        }
        return '';
    }

    public static function displayTabContentForItem(CommonGLPI $item, $tabnum = 1, $withtemplate = 0)
    {
        if ($item instanceof PluginOneclickTemplate) {
            self::showForTemplate($item);
        }
        return true;
    }

    public static function showForTemplate(PluginOneclickTemplate $template): void
    {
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

        $rows = [];
        foreach ($iterator as $row) {
            $item_url = null;
            if (
                in_array($row['action'], [self::ACTION_TICKET_CREATE, self::ACTION_CHANGE_CREATE], true)
                && (int) $row['items_id'] > 0
            ) {
                if ($row['action'] === self::ACTION_CHANGE_CREATE) {
                    $item_url = Change::getFormURLWithID((int) $row['items_id']);
                } else {
                    $item_url = Ticket::getFormURLWithID((int) $row['items_id']);
                }
            }
            $rows[] = [
            'date_creation' => (string) $row['date_creation'],
            'user_name'     => getUserName((int) $row['users_id']),
            'action_label'  => self::getActionLabel($row['action']),
            'items_id'      => (int) $row['items_id'],
            'item_url'      => $item_url,
            ];
        }

        PluginOneclickView::display('audit_tab.html.twig', [
         'caption' => self::getTypeName(Session::getPluralNumber()),
         'rows'    => $rows,
        ]);
    }

    public static function getActionLabel(string $action): string
    {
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
