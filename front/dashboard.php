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

include ('../../../inc/includes.php');

Session::checkLoginUser();

if (!PluginOneclickTemplate::canOperate()) {
   Html::displayRightError();
}

Html::header(
   __('OneClick Dashboard', 'oneclick'),
   $_SERVER['PHP_SELF'],
   'helpdesk',
   'PluginOneclickDashboard'
);

$groups = array_values($_SESSION['glpigroups'] ?? []);

/**
 * Render a usable-template table (Ticket or Change).
 *
 * @param string $caption
 * @param iterable $iterator
 * @param string $create_script Relative front script name
 * @param string $button_label
 * @param string $aria_format sprintf format with %s = template name
 */
$render_template_table = static function (
   string $caption,
   $iterator,
   string $create_script,
   string $button_label,
   string $aria_format
) use ($groups): void {
   echo "<div class='spaced'>";
   echo "<table class='tab_cadre_fixe'>";
   echo "<caption>" . htmlspecialchars($caption, ENT_QUOTES, 'UTF-8') . "</caption>";

   if ($groups === []) {
      echo "<tr class='tab_bg_1'><td colspan='2' class='center'>";
      echo __('You do not belong to any group.', 'oneclick');
      echo "</td></tr>";
   } elseif (count($iterator) === 0) {
      echo "<tr class='tab_bg_1'><td colspan='2' class='center'>";
      echo __('No templates assigned to your groups.', 'oneclick');
      echo "</td></tr>";
   } else {
      echo "<tr>";
      echo "<th scope='col'>" . __('Template', 'oneclick') . "</th>";
      echo "<th scope='col'>" . __('Action') . "</th>";
      echo "</tr>";

      foreach ($iterator as $data) {
         $name = (string) $data['name'];
         $label = sprintf($aria_format, $name);

         echo "<tr class='tab_bg_1'>";
         echo "<td>" . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . "</td>";
         echo "<td class='center'>";
         echo "<form action='" . htmlspecialchars(Plugin::getWebDir('oneclick') . '/front/' . $create_script, ENT_QUOTES, 'UTF-8') . "' method='post'>";
         echo Html::hidden('template_id', ['value' => (int) $data['id']]);
         echo "<button type='submit' name='create' value='1' class='btn btn-primary'";
         echo " title='" . htmlspecialchars($label, ENT_QUOTES, 'UTF-8') . "'";
         echo " aria-label='" . htmlspecialchars($label, ENT_QUOTES, 'UTF-8') . "'>";
         echo htmlspecialchars($button_label, ENT_QUOTES, 'UTF-8');
         echo "</button>";
         Html::closeForm();
         echo "</td></tr>";
      }
   }

   echo "</table>";
   echo "</div>";
};

$render_template_table(
   __('Available Ticket Templates', 'oneclick'),
   PluginOneclickTemplate::getUsableTemplates(),
   'create.php',
   __('Create Ticket', 'oneclick'),
   __('Create ticket from template %s', 'oneclick')
);

$render_template_table(
   __('Available Change Templates', 'oneclick'),
   PluginOneclickChangeTemplate::getUsableTemplates(),
   'createchange.php',
   __('Create Change', 'oneclick'),
   __('Create change from template %s', 'oneclick')
);

Html::footer();
