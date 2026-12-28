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

define('PLUGIN_ONECLICK_VERSION', '1.2.3');

/**
 * Init the hooks of the OneClick plugin
 *
 * @return void
 */
function plugin_init_oneclick()
{
    global $PLUGIN_HOOKS;

    $PLUGIN_HOOKS['csrf_compliant']['oneclick'] = true;

    if (Plugin::isPluginActive('oneclick')) {
       // Compatibility fix: Escalade plugin expects old class name PluginBehaviorsConfig
       // but Behaviors v3.0+ uses namespaced GlpiPlugin\Behaviors\Config
        if (Plugin::isPluginActive('behaviors') && !class_exists('PluginBehaviorsConfig')) {
            if (class_exists('GlpiPlugin\\Behaviors\\Config')) {
                class_alias('GlpiPlugin\\Behaviors\\Config', 'PluginBehaviorsConfig');
            }
        }

       // Classes (needed before menu right checks)
        Plugin::registerClass('PluginOneclickTemplate', ['addtabon' => 'Group']);
        Plugin::registerClass('PluginOneclickChangeTemplate', ['addtabon' => 'Group']);
        Plugin::registerClass('PluginOneclickProfile', ['addtabon' => 'Profile']);
        Plugin::registerClass('PluginOneclickDashboard');
        Plugin::registerClass('PluginOneclickTemplateGroup', ['addtabon' => 'PluginOneclickTemplate']);
        Plugin::registerClass('PluginOneclickChangeTemplateGroup', ['addtabon' => 'PluginOneclickChangeTemplate']);
        Plugin::registerClass('PluginOneclickAudit', ['addtabon' => 'PluginOneclickTemplate']);

       // Assistance dashboard (operators); Administration list (admins)
        if (PluginOneclickTemplate::canOperate()) {
            $PLUGIN_HOOKS['menu_entry']['oneclick'] = 'front/dashboard.php';
        }
        if (PluginOneclickTemplate::canAdminister()) {
            $PLUGIN_HOOKS['config_page']['oneclick'] = 'front/pluginoneclicktemplate.php';
        }
        $PLUGIN_HOOKS['menu_toadd']['oneclick'] = [
         'helpdesk' => 'PluginOneclickDashboard',
         'admin'    => 'PluginOneclickTemplate',
        ];
    }
}

/**
 * Get the name and the version of the OneClick plugin
 *
 * @return array
 */
function plugin_version_oneclick()
{
    return [
      'name'           => 'OneClick',
      'version'        => PLUGIN_ONECLICK_VERSION,
      'author'         => 'Echo-9',
      'license'        => 'GPL V3+',
      'homepage'       => 'https://www.echo-9.org/OneClick.php',
      'requirements'   => [
         'glpi' => [
            'min' => '12.0.0',
            'max' => '12.0.99',
         ]
      ]
    ];
}

/**
 * Check if the plugin can be installed
 *
 * @return boolean
 */
function plugin_oneclick_check_prerequisites()
{
    if (
        version_compare(GLPI_VERSION, '12.0.0', 'lt')
        || version_compare(GLPI_VERSION, '12.0.99', 'gt')
    ) {
        echo "This plugin requires GLPI >= 12.0.0 and <= 12.0.99";
        return false;
    }
    return true;
}

/**
 * Check if the plugin can be uninstalled
 *
 * @return boolean
 */
function plugin_oneclick_check_config()
{
    return true;
}
