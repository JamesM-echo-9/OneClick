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
 * Twig rendering helpers for OneClick plugin screens.
 *
 * Templates live under plugins/oneclick/templates/ and are addressed as
 * @oneclick/<name>.html.twig via GLPI TemplateRenderer.
 */
class PluginOneclickView
{
   /**
    * Display a plugin Twig template (echoes output).
    *
    * @param string $template Path relative to templates/, e.g. dashboard.html.twig
    * @param array  $params   Template variables
    */
    public static function display(string $template, array $params = []): void
    {
        \Glpi\Application\View\TemplateRenderer::getInstance()->display(
            self::namespaced($template),
            $params
        );
    }

   /**
    * Render a plugin Twig template to a string.
    *
    * @param string $template Path relative to templates/
    * @param array  $params   Template variables
    */
    public static function render(string $template, array $params = []): string
    {
        return \Glpi\Application\View\TemplateRenderer::getInstance()->render(
            self::namespaced($template),
            $params
        );
    }

   /**
    * Capture echoed HTML from GLPI dropdowns / Html helpers for injection into Twig.
    *
    * @param callable $callback Callback that echoes markup
    */
    public static function capture(callable $callback): string
    {
        ob_start();
        $callback();
        return (string) ob_get_clean();
    }

   /**
    * @param string $template Relative template path or already-namespaced @oneclick/... path
    */
    private static function namespaced(string $template): string
    {
        $template = ltrim($template, '/');
        if (str_starts_with($template, '@')) {
            return $template;
        }
        return '@oneclick/' . $template;
    }
}
