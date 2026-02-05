<?php

/**
 * -------------------------------------------------------------------------
 * OneClick plugin for GLPI - Base Test Case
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

namespace GlpiPlugin\Oneclick\Tests;

use PHPUnit\Framework\TestCase;

/**
 * Base test case for OneClick plugin tests
 */
abstract class OneclickTestCase extends TestCase
{
    /**
     * Set up before each test
     */
    protected function setUp(): void
    {
        parent::setUp();

        // Login as admin for tests
        $auth = new \Auth();
        $auth->login('glpi', 'glpi', true);

        // Ensure plugin is active
        $plugin = new \Plugin();
        if (!$plugin->isActivated('oneclick')) {
            $plugin->activate('oneclick');
        }
    }

    /**
     * Tear down after each test
     */
    protected function tearDown(): void
    {
        // Logout
        \Session::destroy();

        parent::tearDown();
    }

    /**
     * Create a test entity
     * 
     * @return int Entity ID
     */
    protected function createTestEntity(): int
    {
        $entity = new \Entity();
        $id = $entity->add([
            'name' => 'OneClick Test Entity ' . uniqid(),
            'entities_id' => 0
        ]);

        return $id;
    }

    /**
     * Create a test group
     * 
     * @param int $entity_id Entity ID
     * @return int Group ID
     */
    protected function createTestGroup(int $entity_id = 0): int
    {
        $group = new \Group();
        $id = $group->add([
            'name' => 'OneClick Test Group ' . uniqid(),
            'entities_id' => $entity_id
        ]);

        return $id;
    }

    /**
     * Create a test ITIL category
     * 
     * @return int Category ID
     */
    protected function createTestCategory(): int
    {
        $category = new \ITILCategory();
        $id = $category->add([
            'name' => 'OneClick Test Category ' . uniqid()
        ]);

        return $id;
    }

    /**
     * Clean up test entities
     */
    protected function cleanupTestEntity(int $id): void
    {
        $entity = new \Entity();
        $entity->delete(['id' => $id], true);
    }

    /**
     * Clean up test groups
     */
    protected function cleanupTestGroup(int $id): void
    {
        $group = new \Group();
        $group->delete(['id' => $id], true);
    }

    /**
     * Clean up test categories
     */
    protected function cleanupTestCategory(int $id): void
    {
        $category = new \ITILCategory();
        $category->delete(['id' => $id], true);
    }
}
