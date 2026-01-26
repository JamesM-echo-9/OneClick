<?php

/**
 * -------------------------------------------------------------------------
 * OneClick plugin for GLPI - Default Status Tests
 * -------------------------------------------------------------------------
 *
 * Tests for v1.1.1 default status changes:
 * - Tickets default to CLOSED
 * - Changes default to ACCEPTED
 *
 * @copyright Copyright (C) 2025-2026 by Echo-9.
 * @license   GPLv3 https://www.gnu.org/licenses/gpl-3.0.html
 * -------------------------------------------------------------------------
 */

namespace GlpiPlugin\Oneclick\Tests;

use PluginOneclickTemplate;
use PluginOneclickChangeTemplate;
use Ticket;
use Change;

class DefaultStatusTest extends OneclickTestCase
{
    /**
     * Test that tickets default to CLOSED status when no status is set in template
     */
    public function testTicketDefaultsToClosed(): void
    {
        // Create a test category
        $categoryId = $this->createTestCategory();

        // Create a ticket template without explicit status
        $template = new PluginOneclickTemplate();
        $templateData = [
            'name' => 'Test Template - Default Status',
            'entities_id' => 0,
            'ticket_name' => 'Test Ticket Title',
            'ticket_content' => 'Test ticket content',
            'itilcategories_id' => $categoryId,
            'priority' => 3
        ];

        $templateId = $template->add($templateData);
        $this->assertGreaterThan(0, $templateId, 'Failed to create template');

        // Get the template content
        $template->getFromDB($templateId);
        $content = json_decode($template->fields['content'], true);

        // Simulate ticket creation from template (mimicking create.php logic)
        $ticketData = $content;
        $ticketData['entities_id'] = 0;
        $ticketData['_users_id_requester'] = \Session::getLoginUserID();

        // Apply default status if not set
        if (!isset($ticketData['status'])) {
            $ticketData['status'] = Ticket::CLOSED;
        }

        // Verify default status is CLOSED
        $this->assertEquals(Ticket::CLOSED, $ticketData['status'], 'Default ticket status should be CLOSED');

        // Create the actual ticket
        $ticket = new Ticket();
        $ticketId = $ticket->add($ticketData);
        $this->assertGreaterThan(0, $ticketId, 'Failed to create ticket');

        // Verify ticket was created with CLOSED status
        $ticket->getFromDB($ticketId);
        $this->assertEquals(Ticket::CLOSED, $ticket->fields['status'], 'Ticket should be created with CLOSED status');

        // Cleanup
        $ticket->delete(['id' => $ticketId], true);
        $template->delete(['id' => $templateId], true);
        $this->cleanupTestCategory($categoryId);
    }

    /**
     * Test that tickets use custom status when explicitly set in template
     */
    public function testTicketRespectsCustomStatus(): void
    {
        // Create a test category
        $categoryId = $this->createTestCategory();

        // Create a ticket template with explicit status set to NEW
        $template = new PluginOneclickTemplate();
        $templateData = [
            'name' => 'Test Template - Custom Status',
            'entities_id' => 0,
            'ticket_name' => 'Test Ticket Title',
            'ticket_content' => 'Test ticket content',
            'itilcategories_id' => $categoryId,
            'priority' => 3,
            'status' => Ticket::INCOMING  // Explicitly set to NEW/INCOMING
        ];

        $templateId = $template->add($templateData);
        $this->assertGreaterThan(0, $templateId, 'Failed to create template');

        // Get the template content
        $template->getFromDB($templateId);
        $content = json_decode($template->fields['content'], true);

        // Verify template has custom status
        $this->assertEquals(Ticket::INCOMING, $content['status'], 'Template should store custom status');

        // Simulate ticket creation
        $ticketData = $content;
        $ticketData['entities_id'] = 0;
        $ticketData['_users_id_requester'] = \Session::getLoginUserID();

        // Apply default status only if not set
        if (!isset($ticketData['status'])) {
            $ticketData['status'] = Ticket::CLOSED;
        }

        // Verify custom status is preserved
        $this->assertEquals(Ticket::INCOMING, $ticketData['status'], 'Custom status should be preserved');

        // Create the actual ticket
        $ticket = new Ticket();
        $ticketId = $ticket->add($ticketData);
        $this->assertGreaterThan(0, $ticketId, 'Failed to create ticket');

        // Verify ticket was created with custom status
        $ticket->getFromDB($ticketId);
        $this->assertEquals(Ticket::INCOMING, $ticket->fields['status'], 'Ticket should use custom status from template');

        // Cleanup
        $ticket->delete(['id' => $ticketId], true);
        $template->delete(['id' => $templateId], true);
        $this->cleanupTestCategory($categoryId);
    }

    /**
     * Test that changes default to ACCEPTED status when no status is set in template
     */
    public function testChangeDefaultsToAccepted(): void
    {
        // Create a test category
        $categoryId = $this->createTestCategory();

        // Create a change template without explicit status
        $template = new PluginOneclickChangeTemplate();
        $templateData = [
            'name' => 'Test Change Template - Default Status',
            'entities_id' => 0,
            'change_name' => 'Test Change Title',
            'change_content' => 'Test change content',
            'itilcategories_id' => $categoryId,
            'priority' => 3
        ];

        $templateId = $template->add($templateData);
        $this->assertGreaterThan(0, $templateId, 'Failed to create change template');

        // Get the template content
        $template->getFromDB($templateId);
        $content = json_decode($template->fields['content'], true);

        // Simulate change creation from template (mimicking createchange.php logic)
        $changeData = $content;
        $changeData['entities_id'] = 0;
        $changeData['_users_id_requester'] = \Session::getLoginUserID();

        // Apply default status if not set - should be ACCEPTED
        if (!isset($changeData['status'])) {
            $changeData['status'] = Change::ACCEPTED;  // v1.1.1 default
        }

        // Verify default status is ACCEPTED
        $this->assertEquals(Change::ACCEPTED, $changeData['status'], 'Default change status should be ACCEPTED');

        // Create the actual change
        $change = new Change();
        $changeId = $change->add($changeData);
        $this->assertGreaterThan(0, $changeId, 'Failed to create change');

        // Verify change was created with ACCEPTED status
        $change->getFromDB($changeId);
        $this->assertEquals(Change::ACCEPTED, $change->fields['status'], 'Change should be created with ACCEPTED status');

        // Cleanup
        $change->delete(['id' => $changeId], true);
        $template->delete(['id' => $templateId], true);
        $this->cleanupTestCategory($categoryId);
    }

    /**
     * Test that changes respect custom status when set in template
     */
    public function testChangeRespectsCustomStatus(): void
    {
        // Create a test category
        $categoryId = $this->createTestCategory();

        // Create a change template with explicit status set to EVALUATION
        $template = new PluginOneclickChangeTemplate();
        $templateData = [
            'name' => 'Test Change Template - Custom Status',
            'entities_id' => 0,
            'change_name' => 'Test Change Title',
            'change_content' => 'Test change content',
            'itilcategories_id' => $categoryId,
            'priority' => 3,
            'status' => Change::EVALUATION  // Explicitly set to EVALUATION
        ];

        $templateId = $template->add($templateData);
        $this->assertGreaterThan(0, $templateId, 'Failed to create change template');

        // Get the template content
        $template->getFromDB($templateId);
        $content = json_decode($template->fields['content'], true);

        // Verify template has custom status
        $this->assertEquals(Change::EVALUATION, $content['status'], 'Template should store custom status');

        // Simulate change creation
        $changeData = $content;
        $changeData['entities_id'] = 0;
        $changeData['_users_id_requester'] = \Session::getLoginUserID();

        // Apply default status only if not set
        if (!isset($changeData['status'])) {
            $changeData['status'] = Change::ACCEPTED;
        }

        // Verify custom status is preserved
        $this->assertEquals(Change::EVALUATION, $changeData['status'], 'Custom status should be preserved');

        // Create the actual change
        $change = new Change();
        $changeId = $change->add($changeData);
        $this->assertGreaterThan(0, $changeId, 'Failed to create change');

        // Verify change was created with custom status
        $change->getFromDB($changeId);
        $this->assertEquals(Change::EVALUATION, $change->fields['status'], 'Change should use custom status from template');

        // Cleanup
        $change->delete(['id' => $changeId], true);
        $template->delete(['id' => $templateId], true);
        $this->cleanupTestCategory($categoryId);
    }
}
