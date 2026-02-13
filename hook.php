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
function plugin_oneclick_install()
{
   global $DB;

   $migration = new Migration(100);

   // Create tables
   if (!$DB->tableExists('glpi_plugin_oneclick_templates')) {
      $query = "CREATE TABLE `glpi_plugin_oneclick_templates` (
         `id` int unsigned NOT NULL AUTO_INCREMENT,
         `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
         `content` text COLLATE utf8mb4_unicode_ci,
         `entities_id` int unsigned NOT NULL DEFAULT 0,
         `is_recursive` tinyint NOT NULL DEFAULT 0,
         `users_id` int unsigned NOT NULL,
         `is_active` tinyint NOT NULL DEFAULT 1,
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
      $migration->addField('glpi_plugin_oneclick_templates', 'is_active', 'tinyint NOT NULL DEFAULT 1', ['after' => 'users_id']);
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

   // Create Change Templates table
   if (!$DB->tableExists('glpi_plugin_oneclick_changetemplates')) {
      if ($DB->tableExists('glpi_plugin_oneclick_change_templates')) {
         $migration->renameTable('glpi_plugin_oneclick_change_templates', 'glpi_plugin_oneclick_changetemplates');
      } else {
         $query = "CREATE TABLE `glpi_plugin_oneclick_changetemplates` (
            `id` int unsigned NOT NULL AUTO_INCREMENT,
            `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
            `content` text COLLATE utf8mb4_unicode_ci,
            `entities_id` int unsigned NOT NULL DEFAULT 0,
            `is_recursive` tinyint NOT NULL DEFAULT 0,
            `users_id` int unsigned NOT NULL,
            `is_active` tinyint NOT NULL DEFAULT 1,
            `date_mod` timestamp NULL DEFAULT NULL,
            PRIMARY KEY (`id`),
            KEY `entities_id` (`entities_id`),
            KEY `is_active` (`is_active`)
         ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
         $migration->addPostQuery($query);
      }
   } else {
      // Migration for existing installations
      $migration->addField('glpi_plugin_oneclick_changetemplates', 'entities_id', 'int unsigned NOT NULL DEFAULT 0', ['after' => 'content']);
      $migration->addField('glpi_plugin_oneclick_changetemplates', 'is_recursive', 'tinyint NOT NULL DEFAULT 0', ['after' => 'entities_id']);
      $migration->addField('glpi_plugin_oneclick_changetemplates', 'is_active', 'tinyint NOT NULL DEFAULT 1', ['after' => 'users_id']);
      $migration->addKey('glpi_plugin_oneclick_changetemplates', 'entities_id');
      $migration->addKey('glpi_plugin_oneclick_changetemplates', 'is_active');
   }

   // Create Change Templates Groups table
   if (!$DB->tableExists('glpi_plugin_oneclick_changetemplategroups')) {
      if ($DB->tableExists('glpi_plugin_oneclick_change_templates_groups')) {
         $migration->renameTable('glpi_plugin_oneclick_change_templates_groups', 'glpi_plugin_oneclick_changetemplategroups');
         // Rename field for consistency
         if ($DB->fieldExists('glpi_plugin_oneclick_changetemplategroups', 'plugin_oneclick_change_templates_id')) {
            $migration->changeField('glpi_plugin_oneclick_changetemplategroups', 'plugin_oneclick_change_templates_id', 'plugin_oneclick_changetemplates_id', 'int unsigned NOT NULL');
         }
      } else {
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

   $migration->executeMigration();

   // Automatically grant Super-Admin profile full OneClick rights
   // This makes initial setup easier by enabling both Admin and Operator rights
   $iterator = $DB->request([
      'SELECT' => ['id'],
      'FROM' => 'glpi_profiles',
      'WHERE' => ['name' => 'Super-Admin']
   ]);

   if (count($iterator)) {
      $profile = $iterator->current();
      $profile_id = $profile['id'];

      // Check if rights already exist for this profile
      $existing = $DB->request([
         'FROM' => 'glpi_plugin_oneclick_profiles',
         'WHERE' => ['profiles_id' => $profile_id]
      ]);

      if (!count($existing)) {
         // Insert full rights (3 = Operator + Admin)
         $DB->insert('glpi_plugin_oneclick_profiles', [
            'profiles_id' => $profile_id,
            'rights' => 3  // 1 (Operator) + 2 (Admin) = 3 (Full access)
         ]);
      }
   }

   return true;
}

/**
 * Update hook
 *
 * @param string $current_version Current version of the plugin
 * @return boolean
 */
function plugin_oneclick_update($current_version)
{
   global $DB;

   $migration = new Migration(100);

   // Ensure all tables and fields exist (same as install)
   if (!$DB->tableExists('glpi_plugin_oneclick_templates')) {
      $query = "CREATE TABLE `glpi_plugin_oneclick_templates` (
         `id` int unsigned NOT NULL AUTO_INCREMENT,
         `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
         `content` text COLLATE utf8mb4_unicode_ci,
         `entities_id` int unsigned NOT NULL DEFAULT 0,
         `is_recursive` tinyint NOT NULL DEFAULT 0,
         `users_id` int unsigned NOT NULL,
         `is_active` tinyint NOT NULL DEFAULT 1,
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
      $migration->addField('glpi_plugin_oneclick_templates', 'is_active', 'tinyint NOT NULL DEFAULT 1', ['after' => 'users_id']);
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

   // Create Change Templates table
   if (!$DB->tableExists('glpi_plugin_oneclick_changetemplates')) {
      if ($DB->tableExists('glpi_plugin_oneclick_change_templates')) {
         $migration->renameTable('glpi_plugin_oneclick_change_templates', 'glpi_plugin_oneclick_changetemplates');
      } else {
         $query = "CREATE TABLE `glpi_plugin_oneclick_changetemplates` (
            `id` int unsigned NOT NULL AUTO_INCREMENT,
            `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
            `content` text COLLATE utf8mb4_unicode_ci,
            `entities_id` int unsigned NOT NULL DEFAULT 0,
            `is_recursive` tinyint NOT NULL DEFAULT 0,
            `users_id` int unsigned NOT NULL,
            `is_active` tinyint NOT NULL DEFAULT 1,
            `date_mod` timestamp NULL DEFAULT NULL,
            PRIMARY KEY (`id`),
            KEY `entities_id` (`entities_id`),
            KEY `is_active` (`is_active`)
         ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
         $migration->addPostQuery($query);
      }
   } else {
      // Migration for existing installations
      $migration->addField('glpi_plugin_oneclick_changetemplates', 'entities_id', 'int unsigned NOT NULL DEFAULT 0', ['after' => 'content']);
      $migration->addField('glpi_plugin_oneclick_changetemplates', 'is_recursive', 'tinyint NOT NULL DEFAULT 0', ['after' => 'entities_id']);
      $migration->addField('glpi_plugin_oneclick_changetemplates', 'is_active', 'tinyint NOT NULL DEFAULT 1', ['after' => 'users_id']);
      $migration->addKey('glpi_plugin_oneclick_changetemplates', 'entities_id');
      $migration->addKey('glpi_plugin_oneclick_changetemplates', 'is_active');
   }

   // Create Change Templates Groups table
   if (!$DB->tableExists('glpi_plugin_oneclick_changetemplategroups')) {
      if ($DB->tableExists('glpi_plugin_oneclick_change_templates_groups')) {
         $migration->renameTable('glpi_plugin_oneclick_change_templates_groups', 'glpi_plugin_oneclick_changetemplategroups');
         // Rename field for consistency
         if ($DB->fieldExists('glpi_plugin_oneclick_changetemplategroups', 'plugin_oneclick_change_templates_id')) {
            $migration->changeField('glpi_plugin_oneclick_changetemplategroups', 'plugin_oneclick_change_templates_id', 'plugin_oneclick_changetemplates_id', 'int unsigned NOT NULL');
         }
      } else {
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

   $migration->executeMigration();

   // Automatically grant Super-Admin profile full OneClick rights
   // This makes initial setup easier by enabling both Admin and Operator rights
   $iterator = $DB->request([
      'SELECT' => ['id'],
      'FROM' => 'glpi_profiles',
      'WHERE' => ['name' => 'Super-Admin']
   ]);

   if (count($iterator)) {
      $profile = $iterator->current();
      $profile_id = $profile['id'];

      // Check if rights already exist for this profile
      $existing = $DB->request([
         'FROM' => 'glpi_plugin_oneclick_profiles',
         'WHERE' => ['profiles_id' => $profile_id]
      ]);

      if (!count($existing)) {
         // Insert full rights (3 = Operator + Admin)
         $DB->insert('glpi_plugin_oneclick_profiles', [
            'profiles_id' => $profile_id,
            'rights' => 3  // 1 (Operator) + 2 (Admin) = 3 (Full access)
         ]);
      }
   }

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

   $migration = new Migration(100);

   $tables = [
      'glpi_plugin_oneclick_templates',
      'glpi_plugin_oneclick_templates_groups',
      'glpi_plugin_oneclick_profiles'
   ];

   foreach ($tables as $table) {
      if ($DB->tableExists($table)) {
         $migration->dropTable($table);
      }
   }

   $migration->executeMigration();

   return true;
}
