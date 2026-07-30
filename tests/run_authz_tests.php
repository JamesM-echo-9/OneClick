<?php

/**
 * Critical-path authz tests for OneClick (no GLPI bootstrap).
 *
 * Run: php tests/run_authz_tests.php
 */

declare(strict_types=1);

require dirname(__DIR__) . '/inc/rights.class.php';

$failed = 0;

function oneclick_assert(bool $cond, string $message): void
{
    global $failed;
    if ($cond) {
        echo "PASS  $message\n";
        return;
    }
    $failed++;
    echo "FAIL  $message\n";
}

oneclick_assert(PluginOneclickRights::fromFlags(false, false) === 0, 'no flags => 0');
oneclick_assert(PluginOneclickRights::fromFlags(true, false) === PluginOneclickRights::OPERATOR, 'operator only');
oneclick_assert(PluginOneclickRights::fromFlags(false, true) === PluginOneclickRights::ADMIN, 'admin only');
oneclick_assert(PluginOneclickRights::fromFlags(true, true) === (PluginOneclickRights::OPERATOR | PluginOneclickRights::ADMIN), 'both bits');

oneclick_assert(PluginOneclickRights::canOperate(PluginOneclickRights::OPERATOR) === true, 'operator can operate');
oneclick_assert(PluginOneclickRights::canOperate(PluginOneclickRights::ADMIN) === true, 'admin can operate');
oneclick_assert(PluginOneclickRights::canOperate(0) === false, 'zero cannot operate');

oneclick_assert(PluginOneclickRights::canAdminister(PluginOneclickRights::ADMIN) === true, 'admin can administer');
oneclick_assert(PluginOneclickRights::canAdminister(PluginOneclickRights::OPERATOR) === false, 'operator cannot administer');
oneclick_assert(PluginOneclickRights::canAdminister(PluginOneclickRights::OPERATOR | PluginOneclickRights::ADMIN) === true, 'both can administer');

oneclick_assert(PluginOneclickRights::hasUsableGroups([]) === false, 'empty groups block use');
oneclick_assert(PluginOneclickRights::hasUsableGroups([3, 7]) === true, 'non-empty groups allow use');

oneclick_assert(PluginOneclickRights::isValidTemplateId(0) === false, 'template id 0 invalid');
oneclick_assert(PluginOneclickRights::isValidTemplateId(-1) === false, 'negative template id invalid');
oneclick_assert(PluginOneclickRights::isValidTemplateId(12) === true, 'positive template id valid');

$op = PluginOneclickRights::OPERATOR;
oneclick_assert(
    PluginOneclickRights::mayAttemptCreate($op, 5, [1]) === true,
    'operator with group and template may attempt create'
);
oneclick_assert(
    PluginOneclickRights::mayAttemptCreate(0, 5, [1]) === false,
    'no rights cannot attempt create'
);
oneclick_assert(
    PluginOneclickRights::mayAttemptCreate($op, 0, [1]) === false,
    'invalid template cannot attempt create'
);
oneclick_assert(
    PluginOneclickRights::mayAttemptCreate($op, 5, []) === false,
    'no groups cannot attempt create'
);
oneclick_assert(
    PluginOneclickRights::mayAttemptCreate(PluginOneclickRights::ADMIN, 9, [2]) === true,
    'admin may attempt create'
);

// Same gate applies to Change templates (shared rights helper).
oneclick_assert(
    PluginOneclickRights::mayAttemptCreate($op, 42, [5]) === true,
    'operator may attempt change create with groups'
);
oneclick_assert(
    PluginOneclickRights::mayAttemptCreate(0, 42, [5]) === false,
    'no rights cannot attempt change create'
);

if ($failed > 0) {
    echo "\n$failed test(s) failed.\n";
    exit(1);
}

echo "\nAll authz tests passed.\n";
exit(0);
