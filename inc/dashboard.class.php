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

class PluginOneclickDashboard extends CommonGLPI
{
    public static function getTypeName($nb = 0)
    {
        return __('OneClick Dashboard', 'oneclick');
    }

    public static function getMenuName()
    {
        return __('OneClick Dashboard', 'oneclick');
    }

    public static function getMenuContent()
    {
        if (!PluginOneclickTemplate::canOperate()) {
            return [];
        }

        return [
         'title' => self::getMenuName(),
         'page'  => Plugin::getWebDir('oneclick') . '/front/dashboard.php',
         'icon'  => 'ti ti-dashboard',
        ];
    }

    public static function canView(): bool
    {
        return PluginOneclickTemplate::canOperate();
    }
}
