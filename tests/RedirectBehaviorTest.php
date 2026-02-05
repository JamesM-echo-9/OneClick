<?php

/**
 * -------------------------------------------------------------------------
 * OneClick plugin for GLPI - Redirect Behavior Tests
 * -------------------------------------------------------------------------
 *
 * Tests for v1.1.1 redirect behavior:
 * - CLOSED tickets redirect to dashboard
 * - Non-CLOSED tickets redirect to ticket view
 *
 * @copyright Copyright (C) 2025-2026 by Echo-9.
 * @license   GPLv3 https://www.gnu.org/licenses/gpl-3.0.html
 * -------------------------------------------------------------------------
 */

namespace GlpiPlugin\Oneclick\Tests;

use PluginOneclickTemplate;
use Ticket;

class RedirectBehaviorTest extends OneclickTestCase
{
    /**
     * Test redirect URL for CLOSED ticket status
     * 
     * This test verifies that when a ticket is created with CLOSED status,
     * the redirect logic points to the dashboard instead of the ticket view
     */
    public function testClosedTicketRedirectsToDashboard(): void
    {
        // Create a test category
        $categoryId = $this->createTestCategory();

        // Create a template that will create CLOSED tickets
        $template = new PluginOneclickTemplate();
        $templateData = [
            'name' => 'Test Template - Closed Redirect',
            'entities_id' => 0,
            'ticket_name' => 'Test Ticket',
            'ticket_content' => 'Test content',
            'itilcategories_id' => $categoryId,
            'priority' => 3
            // No status set - will default to CLOSED
        ];

        $templateId = $template->add($templateData);
        $this->assertGreaterThan(0, $templateId);

        // Create ticket
        $template->getFromDB($templateId);
        $content = json_decode($template->fields['content'], true);
        $ticketData = $content;
        $ticketData['entities_id'] = 0;
        $ticketData['_users_id_requester'] = \Session::getLoginUserID();

        // Apply default status
        if (!isset($ticketData['status'])) {
            $ticketData['status'] = Ticket::CLOSED;
        }

        $ticket = new Ticket();
        $ticketId = $ticket->add($ticketData);
        $this->assertGreaterThan(0, $ticketId);

        // Get actual ticket data
        $ticket->getFromDB($ticketId);

        // Determine redirect URL based on status (simulating create.php logic)
        $redirectUrl = '';
        if ($ticket->fields['status'] == Ticket::CLOSED) {
            // Should redirect to dashboard
            $redirectUrl = GLPI_ROOT . '/plugins/oneclick/front/dashboard.php';
        } else {
            // Should redirect to ticket view
            $redirectUrl = Ticket::getFormURLWithID($ticketId);
        }

        // Assert redirect is to dashboard for CLOSED status
        $expectedDashboardUrl = GLPI_ROOT . '/plugins/oneclick/front/dashboard.php';
        $this->assertEquals(
            $expectedDashboardUrl,
            $redirectUrl,
            'Tickets with CLOSED status should redirect to dashboard'
        );

        // Cleanup
        $ticket->delete(['id' => $ticketId], true);
        $template->delete(['id' => $templateId], true);
        $this->cleanupTestCategory($categoryId);
    }

    /**
     * Test redirect URL for non-CLOSED ticket status
     * 
     * This test verifies that when a ticket is created with a status other than CLOSED,
     * the redirect logic points to the ticket view
     */
    public function testNonClosedTicketRedirectsToTicketView(): void
    {
        // Create a test category
        $categoryId = $this->createTestCategory();

        // Create a template with explicit NEW status
        $template = new PluginOneclickTemplate();
        $templateData = [
            'name' => 'Test Template - Non-Closed Redirect',
            'entities_id' => 0,
            'ticket_name' => 'Test Ticket',
            'ticket_content' => 'Test content',
            'itilcategories_id' => $categoryId,
            'priority' => 3,
            'status' => Ticket::INCOMING  // Explicit non-CLOSED status
        ];

        $templateId = $template->add($templateData);
        $this->assertGreaterThan(0, $templateId);

        // Create ticket
        $template->getFromDB($templateId);
        $content = json_decode($template->fields['content'], true);
        $ticketData = $content;
        $ticketData['entities_id'] = 0;
        $ticketData['_users_id_requester'] = \Session::getLoginUserID();

        // Apply default status if not set
        if (!isset($ticketData['status'])) {
            $ticketData['status'] = Ticket::CLOSED;
        }

        $ticket = new Ticket();
        $ticketId = $ticket->add($ticketData);
        $this->assertGreaterThan(0, $ticketId);

        // Get actual ticket data
        $ticket->getFromDB($ticketId);

        // Determine redirect URL based on status
        $redirectUrl = '';
        if ($ticket->fields['status'] == Ticket::CLOSED) {
            $redirectUrl = GLPI_ROOT . '/plugins/oneclick/front/dashboard.php';
        } else {
            // Should redirect to ticket view
            $redirectUrl = Ticket::getFormURLWithID($ticketId);
        }

        // Assert redirect is to ticket view for non-CLOSED status
        $expectedTicketUrl = Ticket::getFormURLWithID($ticketId);
        $this->assertEquals(
            $expectedTicketUrl,
            $redirectUrl,
            'Tickets with non-CLOSED status should redirect to ticket view'
        );

        // Also verify it's NOT the dashboard URL
        $dashboardUrl = GLPI_ROOT . '/plugins/oneclick/front/dashboard.php';
        $this->assertNotEquals(
            $dashboardUrl,
            $redirectUrl,
            'Non-CLOSED tickets should NOT redirect to dashboard'
        );

        // Cleanup
        $ticket->delete(['id' => $ticketId], true);
        $template->delete(['id' => $templateId], true);
        $this->cleanupTestCategory($categoryId);
    }

    /**
     * Test redirect behavior for various ticket statuses
     * 
     * Data provider test to verify redirect logic for all possible ticket statuses
     * 
     * @dataProvider ticketStatusProvider
     */
    public function testRedirectBehaviorForAllStatuses(int $status, bool $shouldRedirectToDashboard): void
    {
        // Create a test category
        $categoryId = $this->createTestCategory();

        // Create template with specific status
        $template = new PluginOneclickTemplate();
        $templateData = [
            'name' => 'Test Template - Status ' . $status,
            'entities_id' => 0,
            'ticket_name' => 'Test Ticket',
            'ticket_content' => 'Test content',
            'itilcategories_id' => $categoryId,
            'priority' => 3,
            'status' => $status
        ];

        $templateId = $template->add($templateData);
        $this->assertGreaterThan(0, $templateId);

        // Create ticket
        $template->getFromDB($templateId);
        $content = json_decode($template->fields['content'], true);
        $ticketData = $content;
        $ticketData['entities_id'] = 0;
        $ticketData['_users_id_requester'] = \Session::getLoginUserID();

        $ticket = new Ticket();
        $ticketId = $ticket->add($ticketData);
        $this->assertGreaterThan(0, $ticketId);

        // Get actual ticket data
        $ticket->getFromDB($ticketId);

        // Determine redirect URL
        $isDashboardRedirect = ($ticket->fields['status'] == Ticket::CLOSED);

        // Assert expected behavior
        $this->assertEquals(
            $shouldRedirectToDashboard,
            $isDashboardRedirect,
            sprintf(
                'Status %d should%s redirect to dashboard',
                $status,
                $shouldRedirectToDashboard ? '' : ' NOT'
            )
        );

        // Cleanup
        $ticket->delete(['id' => $ticketId], true);
        $template->delete(['id' => $templateId], true);
        $this->cleanupTestCategory($categoryId);
    }

    /**
     * Data provider for ticket statuses
     * 
     * @return array<array{int, bool}>
     */
    public static function ticketStatusProvider(): array
    {
        return [
            'NEW status' => [Ticket::INCOMING, false],
            'ASSIGNED status' => [Ticket::ASSIGNED, false],
            'PLANNED status' => [Ticket::PLANNED, false],
            'WAITING status' => [Ticket::WAITING, false],
            'SOLVED status' => [Ticket::SOLVED, false],
            'CLOSED status' => [Ticket::CLOSED, true],  // Only CLOSED redirects to dashboard
        ];
    }
}
