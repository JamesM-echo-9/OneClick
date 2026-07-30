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
 * Install hook
 *
 * @return boolean
 */
function plugin_oneclick_install() {
   global $DB;

   $migration = new Migration(103);

   // Create tables
   if (!$DB->tableExists('glpi_plugin_oneclick_templates')) {
      $query = "CREATE TABLE `glpi_plugin_oneclick_templates` (
         `id` int unsigned NOT NULL AUTO_INCREMENT,
         `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
         `content` text COLLATE utf8mb4_unicode_ci,
         `entities_id` int unsigned NOT NULL DEFAULT 0,
         `is_recursive` tinyint NOT NULL DEFAULT 0,
         `is_active` tinyint NOT NULL DEFAULT 1,
         `users_id` int unsigned NOT NULL,
         `date_mod` timestamp NULL DEFAULT NULL,
         PRIMARY KEY (`id`),
         KEY `entities_id` (`entities_id`),
         KEY `is_active` (`is_active`)
      ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
      $migration->addPostQuery($query);
   } else {
      // Migration for existing installations
      $migration->addField('glpi_plugin_oneclick_templates', 'entities_id', 'int unsigned NOT NULL DEFAULT 0', ['after' => 'content']);
      $migration->addField('glpi_plugin_oneclick_templates', 'is_recursive', 'tinyint NOT NULL DEFAULT 0', ['after' => 'entities_id']);
      $migration->addField('glpi_plugin_oneclick_templates', 'is_active', 'bool', ['value' => 1]);
      $migration->addKey('glpi_plugin_oneclick_templates', 'entities_id');
      $migration->addKey('glpi_plugin_oneclick_templates', 'is_active');
   }

   if (!$DB->tableExists('glpi_plugin_oneclick_templates_groups')) {
      $query = "CREATE TABLE `glpi_plugin_oneclick_templates_groups` (
         `id` int unsigned NOT NULL AUTO_INCREMENT,
         `plugin_oneclick_templates_id` int unsigned NOT NULL,
         `groups_id` int unsigned NOT NULL,
         PRIMARY KEY (`id`),
         KEY `plugin_oneclick_templates_id` (`plugin_oneclick_templates_id`),
         KEY `groups_id` (`groups_id`)
      ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
      $migration->addPostQuery($query);
   }

   if (!$DB->tableExists('glpi_plugin_oneclick_changetemplates')) {
      $query = "CREATE TABLE `glpi_plugin_oneclick_changetemplates` (
         `id` int unsigned NOT NULL AUTO_INCREMENT,
         `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
         `content` text COLLATE utf8mb4_unicode_ci,
         `entities_id` int unsigned NOT NULL DEFAULT 0,
         `is_recursive` tinyint NOT NULL DEFAULT 0,
         `is_active` tinyint NOT NULL DEFAULT 1,
         `users_id` int unsigned NOT NULL,
         `date_mod` timestamp NULL DEFAULT NULL,
         PRIMARY KEY (`id`),
         KEY `entities_id` (`entities_id`),
         KEY `is_active` (`is_active`)
      ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
      $migration->addPostQuery($query);
   } else {
      $migration->addField('glpi_plugin_oneclick_changetemplates', 'entities_id', 'int unsigned NOT NULL DEFAULT 0', ['after' => 'content']);
      $migration->addField('glpi_plugin_oneclick_changetemplates', 'is_recursive', 'tinyint NOT NULL DEFAULT 0', ['after' => 'entities_id']);
      $migration->addField('glpi_plugin_oneclick_changetemplates', 'is_active', 'bool', ['value' => 1]);
      $migration->addKey('glpi_plugin_oneclick_changetemplates', 'entities_id');
      $migration->addKey('glpi_plugin_oneclick_changetemplates', 'is_active');
   }

   if (!$DB->tableExists('glpi_plugin_oneclick_changetemplategroups')) {
      $query = "CREATE TABLE `glpi_plugin_oneclick_changetemplategroups` (
         `id` int unsigned NOT NULL AUTO_INCREMENT,
         `plugin_oneclick_changetemplates_id` int unsigned NOT NULL,
         `groups_id` int unsigned NOT NULL,
         PRIMARY KEY (`id`),
         KEY `plugin_oneclick_changetemplates_id` (`plugin_oneclick_changetemplates_id`),
         KEY `groups_id` (`groups_id`)
      ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
      $migration->addPostQuery($query);
   }

   if (!$DB->tableExists('glpi_plugin_oneclick_profiles')) {
      $query = "CREATE TABLE `glpi_plugin_oneclick_profiles` (
         `id` int unsigned NOT NULL AUTO_INCREMENT,
         `profiles_id` int unsigned NOT NULL,
         `rights` int NOT NULL DEFAULT 0,
         PRIMARY KEY (`id`),
         KEY `profiles_id` (`profiles_id`)
      ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
      $migration->addPostQuery($query);
   }

   if (!$DB->tableExists('glpi_plugin_oneclick_audits')) {
      $query = "CREATE TABLE `glpi_plugin_oneclick_audits` (
         `id` int unsigned NOT NULL AUTO_INCREMENT,
         `date_creation` timestamp NULL DEFAULT NULL,
         `users_id` int unsigned NOT NULL DEFAULT 0,
         `action` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
         `plugin_oneclick_templates_id` int unsigned NOT NULL DEFAULT 0,
         `items_id` int unsigned NOT NULL DEFAULT 0,
         PRIMARY KEY (`id`),
         KEY `date_creation` (`date_creation`),
         KEY `users_id` (`users_id`),
         KEY `action` (`action`),
         KEY `plugin_oneclick_templates_id` (`plugin_oneclick_templates_id`)
      ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
      $migration->addPostQuery($query);
   }

   $migration->executeMigration();

   plugin_oneclick_grant_super_admin_rights();

   return true;
}

/**
 * Grant Operator + Admin OneClick rights to the Super-Admin profile when missing.
 * Ensures menus appear after install/update without manual profile setup.
 */
function plugin_oneclick_grant_super_admin_rights(): void {
   global $DB;

   if (!$DB->tableExists('glpi_plugin_oneclick_profiles')) {
      return;
   }

   $full_rights = 3; // Operator (1) + Admin (2)

   $profile_ids = [];
   foreach ($DB->request([
      'SELECT' => ['id'],
      'FROM'   => 'glpi_profiles',
      'WHERE'  => ['name' => 'Super-Admin'],
   ]) as $row) {
      $profile_ids[] = (int) $row['id'];
   }

   // Default GLPI super-admin profile id (name may differ when localised).
   if ($profile_ids === []) {
      $profile_ids[] = 4;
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

      if (count($existing)) {
         $row = $existing->current();
         if ((int) $row['rights'] === 0) {
            $DB->update(
               'glpi_plugin_oneclick_profiles',
               ['rights' => $full_rights],
               ['id' => (int) $row['id']]
            );
         }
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
function plugin_oneclick_update($current_version) {
   plugin_oneclick_install();
   plugin_oneclick_grant_super_admin_rights();
   return true;
}

/**
 * Uninstall hook
 *
 * @return boolean
 */
function plugin_oneclick_uninstall() {
   global $DB;

   $migration = new Migration(100);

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
