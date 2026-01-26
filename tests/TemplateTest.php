<?php

/**
 * -------------------------------------------------------------------------
 * OneClick plugin for GLPI - Template Tests
 * -------------------------------------------------------------------------
 *
 * Tests for v1.1.1 template functionality:
 * - Template creation and management
 * - Group assignment
 * - Template content validation
 *
 * @copyright Copyright (C) 2025-2026 by Echo-9.
 * @license   GPLv3 https://www.gnu.org/licenses/gpl-3.0.html
 * -------------------------------------------------------------------------
 */

namespace GlpiPlugin\Oneclick\Tests;

use PluginOneclickTemplate;
use PluginOneclickChangeTemplate;
use PluginOneclickTemplateGroup;
use PluginOneclickChangeTemplateGroup;

class TemplateTest extends OneclickTestCase
{
    /**
     * Test ticket template creation
     */
    public function testCreateTicketTemplate(): void
    {
        $categoryId = $this->createTestCategory();

        $template = new PluginOneclickTemplate();
        $data = [
            'name' => 'Test Ticket Template',
            'entities_id' => 0,
            'is_recursive' => 0,
            'is_active' => 1,
            'ticket_name' => 'Test Ticket',
            'ticket_content' => 'Test Description',
            'itilcategories_id' => $categoryId,
            'priority' => 3
        ];

        $id = $template->add($data);
        $this->assertGreaterThan(0, $id, 'Template should be created successfully');

        // Verify template data
        $template->getFromDB($id);
        $this->assertEquals('Test Ticket Template', $template->fields['name']);
        $this->assertEquals(1, $template->fields['is_active']);

        // Verify content is properly encoded
        $content = json_decode($template->fields['content'], true);
        $this->assertIsArray($content);
        $this->assertEquals('Test Ticket', $content['name']);
        $this->assertEquals('Test Description', $content['content']);
        $this->assertEquals($categoryId, $content['itilcategories_id']);
        $this->assertEquals(3, $content['priority']);

        // Cleanup
        $template->delete(['id' => $id], true);
        $this->cleanupTestCategory($categoryId);
    }

    /**
     * Test change template creation
     */
    public function testCreateChangeTemplate(): void
    {
        $categoryId = $this->createTestCategory();

        $template = new PluginOneclickChangeTemplate();
        $data = [
            'name' => 'Test Change Template',
            'entities_id' => 0,
            'is_recursive' => 0,
            'is_active' => 1,
            'change_name' => 'Test Change',
            'change_content' => 'Test Description',
            'itilcategories_id' => $categoryId,
            'priority' => 3,
            'impactcontent' => 'Impact analysis text',
            'rolloutplancontent' => 'Deployment plan'
        ];

        $id = $template->add($data);
        $this->assertGreaterThan(0, $id, 'Change template should be created successfully');

        // Verify template data
        $template->getFromDB($id);
        $this->assertEquals('Test Change Template', $template->fields['name']);

        // Verify content includes change-specific fields
        $content = json_decode($template->fields['content'], true);
        $this->assertIsArray($content);
        $this->assertEquals('Test Change', $content['name']);
        $this->assertEquals('Impact analysis text', $content['impactcontent']);
        $this->assertEquals('Deployment plan', $content['rolloutplancontent']);

        // Cleanup
        $template->delete(['id' => $id], true);
        $this->cleanupTestCategory($categoryId);
    }

    /**
     * Test assigning groups to ticket template
     */
    public function testAssignGroupToTicketTemplate(): void
    {
        global $DB;

        $categoryId = $this->createTestCategory();
        $groupId = $this->createTestGroup();

        // Create template
        $template = new PluginOneclickTemplate();
        $templateId = $template->add([
            'name' => 'Test Template for Groups',
            'entities_id' => 0,
            'ticket_name' => 'Test',
            'ticket_content' => 'Test',
            'itilcategories_id' => $categoryId,
            'priority' => 3
        ]);
        $this->assertGreaterThan(0, $templateId);

        // Assign group to template
        $DB->insert('glpi_plugin_oneclick_templates_groups', [
            'plugin_oneclick_templates_id' => $templateId,
            'groups_id' => $groupId
        ]);

        // Verify assignment
        $result = $DB->request([
            'FROM' => 'glpi_plugin_oneclick_templates_groups',
            'WHERE' => [
                'plugin_oneclick_templates_id' => $templateId,
                'groups_id' => $groupId
            ]
        ]);

        $this->assertCount(1, $result, 'Group should be assigned to template');

        // Cleanup
        $DB->delete('glpi_plugin_oneclick_templates_groups', [
            'plugin_oneclick_templates_id' => $templateId,
            'groups_id' => $groupId
        ]);
        $template->delete(['id' => $templateId], true);
        $this->cleanupTestGroup($groupId);
        $this->cleanupTestCategory($categoryId);
    }

    /**
     * Test assigning groups to change template
     */
    public function testAssignGroupToChangeTemplate(): void
    {
        global $DB;

        $categoryId = $this->createTestCategory();
        $groupId = $this->createTestGroup();

        // Create change template
        $template = new PluginOneclickChangeTemplate();
        $templateId = $template->add([
            'name' => 'Test Change Template for Groups',
            'entities_id' => 0,
            'change_name' => 'Test',
            'change_content' => 'Test',
            'itilcategories_id' => $categoryId,
            'priority' => 3
        ]);
        $this->assertGreaterThan(0, $templateId);

        // Assign group to template
        $DB->insert('glpi_plugin_oneclick_changetemplategroups', [
            'plugin_oneclick_changetemplates_id' => $templateId,
            'groups_id' => $groupId
        ]);

        // Verify assignment
        $result = $DB->request([
            'FROM' => 'glpi_plugin_oneclick_changetemplategroups',
            'WHERE' => [
                'plugin_oneclick_changetemplates_id' => $templateId,
                'groups_id' => $groupId
            ]
        ]);

        $this->assertCount(1, $result, 'Group should be assigned to change template');

        // Cleanup
        $DB->delete('glpi_plugin_oneclick_changetemplategroups', [
            'plugin_oneclick_changetemplates_id' => $templateId,
            'groups_id' => $groupId
        ]);
        $template->delete(['id' => $templateId], true);
        $this->cleanupTestGroup($groupId);
        $this->cleanupTestCategory($categoryId);
    }

    /**
     * Test template is_active field
     */
    public function testTemplateActiveStatus(): void
    {
        $categoryId = $this->createTestCategory();

        // Create active template
        $template = new PluginOneclickTemplate();
        $templateId = $template->add([
            'name' => 'Active Template',
            'entities_id' => 0,
            'is_active' => 1,
            'ticket_name' => 'Test',
            'ticket_content' => 'Test',
            'itilcategories_id' => $categoryId,
            'priority' => 3
        ]);

        $template->getFromDB($templateId);
        $this->assertEquals(1, $template->fields['is_active'], 'Template should be active');

        // Update to inactive
        $template->update([
            'id' => $templateId,
            'is_active' => 0
        ]);

        $template->getFromDB($templateId);
        $this->assertEquals(0, $template->fields['is_active'], 'Template should be inactive');

        // Cleanup
        $template->delete(['id' => $templateId], true);
        $this->cleanupTestCategory($categoryId);
    }

    /**
     * Test template with all fields populated
     */
    public function testTemplateWithAllFields(): void
    {
        $categoryId = $this->createTestCategory();
        $entityId = $this->createTestEntity();
        $groupId = $this->createTestGroup($entityId);

        // Create template with all possible fields
        $template = new PluginOneclickTemplate();
        $data = [
            'name' => 'Complete Template',
            'entities_id' => $entityId,
            'is_recursive' => 1,
            'is_active' => 1,
            'ticket_name' => 'Complete Ticket',
            'ticket_content' => 'Detailed description',
            'itilcategories_id' => $categoryId,
            'priority' => 4,
            'urgency' => 3,
            'impact' => 4,
            'type' => 1, // Incident
            'status' => \Ticket::ASSIGNED,
            '_groups_id_assign' => $groupId
        ];

        $id = $template->add($data);
        $this->assertGreaterThan(0, $id);

        // Verify all fields are stored
        $template->getFromDB($id);
        $content = json_decode($template->fields['content'], true);

        $this->assertEquals('Complete Ticket', $content['name']);
        $this->assertEquals(4, $content['priority']);
        $this->assertEquals(3, $content['urgency']);
        $this->assertEquals(4, $content['impact']);
        $this->assertEquals(1, $content['type']);
        $this->assertEquals(\Ticket::ASSIGNED, $content['status']);
        $this->assertEquals($groupId, $content['_groups_id_assign']);

        // Cleanup
        $template->delete(['id' => $id], true);
        $this->cleanupTestGroup($groupId);
        $this->cleanupTestEntity($entityId);
        $this->cleanupTestCategory($categoryId);
    }
}
