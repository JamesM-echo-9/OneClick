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

include('../../../inc/includes.php');

Session::checkLoginUser();

if (!PluginOneclickTemplate::canOperate()) {
    throw new \Glpi\Exception\Http\AccessDeniedHttpException();
}

Html::header(
    __('OneClick Dashboard', 'oneclick'),
    $_SERVER['PHP_SELF'],
    'helpdesk',
    'PluginOneclickDashboard'
);

$groups = array_values($_SESSION['glpigroups'] ?? []);
$webdir = '/plugins/oneclick';
$csrf_token = Session::getNewCSRFToken();

$build_rows = static function ($iterator, string $aria_format): array {
    $rows = [];
    foreach ($iterator as $data) {
        $name = (string) $data['name'];
        $rows[] = [
         'id'         => (int) $data['id'],
         'name'       => $name,
         'aria_label' => sprintf($aria_format, $name),
        ];
    }
    return $rows;
};

$sections = [
   [
      'caption'      => __('Available Ticket Templates', 'oneclick'),
      'create_url'   => $webdir . '/front/create.php',
      'button_label' => __('Create Ticket', 'oneclick'),
      'rows'         => $build_rows(
          PluginOneclickTemplate::getUsableTemplates(),
          __('Create ticket from template %s', 'oneclick')
      ),
   ],
   [
      'caption'      => __('Available Change Templates', 'oneclick'),
      'create_url'   => $webdir . '/front/createchange.php',
      'button_label' => __('Create Change', 'oneclick'),
      'rows'         => $build_rows(
          PluginOneclickChangeTemplate::getUsableTemplates(),
          __('Create change from template %s', 'oneclick')
      ),
   ],
];

PluginOneclickView::display('dashboard.html.twig', [
   'no_groups'  => $groups === [],
   'csrf_token' => $csrf_token,
   'sections'   => $sections,
]);

Html::footer();
