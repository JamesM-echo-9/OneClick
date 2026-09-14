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

/**
 * Create an empty InnoDB table with only an auto-increment id (bootstrap for Migration::addField).
 */
function plugin_oneclick_allowed_tables(): array
{
    return [
        'glpi_plugin_oneclick_templates',
        'glpi_plugin_oneclick_templates_groups',
        'glpi_plugin_oneclick_changetemplates',
        'glpi_plugin_oneclick_changetemplategroups',
        'glpi_plugin_oneclick_profiles',
        'glpi_plugin_oneclick_audits',
    ];
}

function plugin_oneclick_ensure_table(string $table): void
{
    global $DB;

    if (!in_array($table, plugin_oneclick_allowed_tables(), true)) {
        return;
    }

    if ($DB->tableExists($table)) {
        return;
    }

    $charset   = DBConnection::getDefaultCharset();
    $collation = DBConnection::getDefaultCollation();
    $sign      = DBConnection::getDefaultPrimaryKeySignOption();

    // Minimal CREATE only — columns/indexes added via Migration helpers (marketplace ORM intent).
    $DB->doQuery(
        "CREATE TABLE `$table` (
            `id` int {$sign} NOT NULL AUTO_INCREMENT,
            PRIMARY KEY (`id`)
         ) ENGINE=InnoDB DEFAULT CHARSET={$charset} COLLATE={$collation} ROW_FORMAT=DYNAMIC"
    );
}

/**
 * Queue schema for all OneClick tables using Migration::addField / addKey.
 */
function plugin_oneclick_migrate_schema(Migration $migration): void
{
    // Ticket templates
    plugin_oneclick_ensure_table('glpi_plugin_oneclick_templates');
    $migration->addField('glpi_plugin_oneclick_templates', 'name', 'string', ['null' => false, 'value' => '']);
    $migration->addField('glpi_plugin_oneclick_templates', 'content', 'text');
    $migration->addField('glpi_plugin_oneclick_templates', 'entities_id', 'fkey');
    $migration->addField('glpi_plugin_oneclick_templates', 'is_recursive', 'bool');
    $migration->addField('glpi_plugin_oneclick_templates', 'is_active', 'bool', ['value' => 1]);
    $migration->addField('glpi_plugin_oneclick_templates', 'users_id', 'fkey');
    $migration->addField('glpi_plugin_oneclick_templates', 'date_mod', 'timestamp');
    $migration->addKey('glpi_plugin_oneclick_templates', 'entities_id');
    $migration->addKey('glpi_plugin_oneclick_templates', 'is_active');

    // Ticket template ↔ group
    plugin_oneclick_ensure_table('glpi_plugin_oneclick_templates_groups');
    $migration->addField('glpi_plugin_oneclick_templates_groups', 'plugin_oneclick_templates_id', 'fkey');
    $migration->addField('glpi_plugin_oneclick_templates_groups', 'groups_id', 'fkey');
    $migration->addKey('glpi_plugin_oneclick_templates_groups', 'plugin_oneclick_templates_id');
    $migration->addKey('glpi_plugin_oneclick_templates_groups', 'groups_id');

    // Change templates
    plugin_oneclick_ensure_table('glpi_plugin_oneclick_changetemplates');
    $migration->addField('glpi_plugin_oneclick_changetemplates', 'name', 'string', ['null' => false, 'value' => '']);
    $migration->addField('glpi_plugin_oneclick_changetemplates', 'content', 'text');
    $migration->addField('glpi_plugin_oneclick_changetemplates', 'entities_id', 'fkey');
    $migration->addField('glpi_plugin_oneclick_changetemplates', 'is_recursive', 'bool');
    $migration->addField('glpi_plugin_oneclick_changetemplates', 'is_active', 'bool', ['value' => 1]);
    $migration->addField('glpi_plugin_oneclick_changetemplates', 'users_id', 'fkey');
    $migration->addField('glpi_plugin_oneclick_changetemplates', 'date_mod', 'timestamp');
    $migration->addKey('glpi_plugin_oneclick_changetemplates', 'entities_id');
    $migration->addKey('glpi_plugin_oneclick_changetemplates', 'is_active');

    // Change template ↔ group
    plugin_oneclick_ensure_table('glpi_plugin_oneclick_changetemplategroups');
    $migration->addField('glpi_plugin_oneclick_changetemplategroups', 'plugin_oneclick_changetemplates_id', 'fkey');
    $migration->addField('glpi_plugin_oneclick_changetemplategroups', 'groups_id', 'fkey');
    $migration->addKey('glpi_plugin_oneclick_changetemplategroups', 'plugin_oneclick_changetemplates_id');
    $migration->addKey('glpi_plugin_oneclick_changetemplategroups', 'groups_id');

    // Profile rights
    plugin_oneclick_ensure_table('glpi_plugin_oneclick_profiles');
    $migration->addField('glpi_plugin_oneclick_profiles', 'profiles_id', 'fkey');
    $migration->addField('glpi_plugin_oneclick_profiles', 'rights', 'integer', ['value' => 0]);
    $migration->addKey('glpi_plugin_oneclick_profiles', 'profiles_id');

    // Audit log
    plugin_oneclick_ensure_table('glpi_plugin_oneclick_audits');
    $migration->addField('glpi_plugin_oneclick_audits', 'date_creation', 'timestamp');
    $migration->addField('glpi_plugin_oneclick_audits', 'users_id', 'fkey');
    $migration->addField('glpi_plugin_oneclick_audits', 'action', 'string', ['null' => false, 'value' => '']);
    $migration->addField('glpi_plugin_oneclick_audits', 'plugin_oneclick_templates_id', 'fkey');
    $migration->addField('glpi_plugin_oneclick_audits', 'items_id', 'fkey');
    $migration->addKey('glpi_plugin_oneclick_audits', 'date_creation');
    $migration->addKey('glpi_plugin_oneclick_audits', 'users_id');
    $migration->addKey('glpi_plugin_oneclick_audits', 'action');
    $migration->addKey('glpi_plugin_oneclick_audits', 'plugin_oneclick_templates_id');
}

/**
 * Install hook
 *
 * @return boolean
 */
function plugin_oneclick_install()
{
    $migration = new Migration(PLUGIN_ONECLICK_VERSION);
    plugin_oneclick_migrate_schema($migration);
    $migration->executeMigration();
    plugin_oneclick_grant_super_admin_rights();

    return true;
}

/**
 * Grant Operator + Admin OneClick rights to the Super-Admin profile when missing.
 * Ensures menus appear after install/update without manual profile setup.
 */
function plugin_oneclick_grant_super_admin_rights(): void
{
    global $DB;

    if (!$DB->tableExists('glpi_plugin_oneclick_profiles')) {
        return;
    }

    $full_rights = 3; // Operator (1) + Admin (2)

    $profile_ids = [];
    if (method_exists('Profile', 'getSuperAdminProfilesId')) {
        foreach (Profile::getSuperAdminProfilesId() as $profile_id) {
            $profile_ids[] = (int) $profile_id;
        }
    }

    // Name match only when the API is unavailable. Never guess a profile id.
    if ($profile_ids === []) {
        foreach (
            $DB->request([
            'SELECT' => ['id'],
            'FROM'   => 'glpi_profiles',
            'WHERE'  => ['name' => 'Super-Admin'],
            ]) as $row
        ) {
            $profile_ids[] = (int) $row['id'];
        }
    }

    foreach (array_unique($profile_ids) as $profile_id) {
        if ($profile_id <= 0) {
            continue;
        }

        $existing = $DB->request([
            'FROM'  => 'glpi_plugin_oneclick_profiles',
            'WHERE' => ['profiles_id' => $profile_id],
            'LIMIT' => 1,
        ]);

        // Leave existing rows alone, including an explicit rights = 0 revocation.
        if (count($existing)) {
            continue;
        }

        $DB->insert('glpi_plugin_oneclick_profiles', [
            'profiles_id' => $profile_id,
            'rights'      => $full_rights,
        ]);
    }
}

/**
 * Run on plugin version change (Setup > Plugins > Update).
 *
 * @param string $current_version Previously installed version
 * @return boolean
 */
function plugin_oneclick_update($current_version)
{
    plugin_oneclick_install();
    plugin_oneclick_grant_super_admin_rights();
    return true;
}

/**
 * Uninstall hook
 *
 * @return boolean
 */
function plugin_oneclick_uninstall()
{
    global $DB;

    $migration = new Migration(PLUGIN_ONECLICK_VERSION);

    $tables = [
        'glpi_plugin_oneclick_templates',
        'glpi_plugin_oneclick_templates_groups',
        'glpi_plugin_oneclick_changetemplates',
        'glpi_plugin_oneclick_changetemplategroups',
        'glpi_plugin_oneclick_profiles',
        'glpi_plugin_oneclick_audits',
    ];

    foreach ($tables as $table) {
        if ($DB->tableExists($table)) {
            $migration->dropTable($table);
        }
    }

    $migration->executeMigration();

    return true;
}
