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

class PluginOneclickProfile extends CommonDBTM
{
    public static function canCreate(): bool
    {
        return Session::haveRight('profile', UPDATE);
    }

    public static function canUpdate(): bool
    {
        return Session::haveRight('profile', UPDATE);
    }

    public static function canView(): bool
    {
        return Session::haveRight('profile', READ);
    }

    public function getTabNameForItem(CommonGLPI $item, $withtemplate = 0)
    {
        if ($item->getType() == 'Profile') {
            return __('OneClick', 'oneclick');
        }
        return '';
    }

    public static function displayTabContentForItem(CommonGLPI $item, $tabnum = 1, $withtemplate = 0)
    {
        if ($item->getType() == 'Profile') {
            self::showRightsForm($item);
        }
        return true;
    }

    public static function showRightsForm(Profile $profile)
    {
        global $DB;

        $ID = $profile->getID();
        $can_edit = Session::haveRight('profile', UPDATE);

        $rights = 0;
        $iterator = $DB->request([
         'FROM'  => 'glpi_plugin_oneclick_profiles',
         'WHERE' => ['profiles_id' => $ID],
        ]);

        $row_id = 0;
        if (count($iterator)) {
            $data = $iterator->current();
            $rights = $data['rights'];
            $row_id = $data['id'];
        }

        PluginOneclickView::display('profile_rights.html.twig', [
         'form_url'          => Toolbox::getItemTypeFormURL(__CLASS__),
         'can_edit'          => $can_edit,
         'profiles_id'       => $ID,
         'row_id'            => (int) $row_id,
         'csrf_token'        => Session::getNewCSRFToken(),
         'operator_dropdown' => PluginOneclickView::capture(static function () use ($rights) {
            Dropdown::showYesNo('right_operator', ($rights & PluginOneclickTemplate::RIGHT_OPERATOR));
         }),
         'admin_dropdown'    => PluginOneclickView::capture(static function () use ($rights) {
            Dropdown::showYesNo('right_admin', ($rights & PluginOneclickTemplate::RIGHT_ADMIN) ? 1 : 0);
         }),
         'submit_update'     => PluginOneclickView::capture(static function () {
            echo Html::submit(_sx('button', 'Save'), ['name' => 'update']);
         }),
         'submit_add'        => PluginOneclickView::capture(static function () {
            echo Html::submit(_sx('button', 'Add'), ['name' => 'add']);
         }),
        ]);
    }

    public function prepareInputForAdd($input)
    {
        $input['profiles_id'] = (int) ($input['profiles_id'] ?? 0);
        if ($input['profiles_id'] <= 0 || !Profile::getById($input['profiles_id'])) {
            return false;
        }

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

    public function prepareInputForUpdate($input)
    {
        return $this->prepareInputForAdd($input);
    }

    public function post_addItem()
    {
        PluginOneclickTemplate::clearRightsCache();
    }

    public function post_updateItem($history = true)
    {
        PluginOneclickTemplate::clearRightsCache();
    }
}
