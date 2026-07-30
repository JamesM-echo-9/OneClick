<?php

/**
 * -------------------------------------------------------------------------
 * OneClick plugin for GLPI
 * -------------------------------------------------------------------------
 *
 * Pure rights helpers (no GLPI bootstrap required) for authz tests and shared use.
 *
 * @license   GPLv3 https://www.gnu.org/licenses/gpl-3.0.html
 * -------------------------------------------------------------------------
 */

class PluginOneclickRights
{
    public const OPERATOR = 1;
    public const ADMIN = 2;

    public static function includes(int $rights, int $bit): bool
    {
        return (bool) ($rights & $bit);
    }

    public static function fromFlags(bool $operator, bool $admin): int
    {
        $rights = 0;
        if ($operator) {
            $rights |= self::OPERATOR;
        }
        if ($admin) {
            $rights |= self::ADMIN;
        }
        return $rights;
    }

    public static function canOperate(int $rights): bool
    {
        return self::includes($rights, self::OPERATOR) || self::includes($rights, self::ADMIN);
    }

    public static function canAdminister(int $rights): bool
    {
        return self::includes($rights, self::ADMIN);
    }

   /**
    * Operators with no groups cannot use any template.
    */
    public static function hasUsableGroups(array $groups): bool
    {
        return array_values($groups) !== [];
    }

    public static function isValidTemplateId(int $templates_id): bool
    {
        return $templates_id > 0;
    }

   /**
    * Gate used before DB checks on create.
    */
    public static function mayAttemptCreate(int $rights, int $templates_id, array $groups): bool
    {
        return self::canOperate($rights)
         && self::isValidTemplateId($templates_id)
         && self::hasUsableGroups($groups);
    }
}
