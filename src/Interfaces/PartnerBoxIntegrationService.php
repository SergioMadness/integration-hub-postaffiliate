<?php

declare(strict_types=1);

namespace professionalweb\IntegrationHub\Postaffiliate\Interfaces;

/**
 * Interface for service for integration with partner box
 * @package professionalweb\IntegrationHub\Postaffiliate\Interfaces
 */
interface PartnerBoxIntegrationService
{
    public const STATUS_APPROVED = 'A';

    public const STATUS_PENDING = 'P';

    public const STATUS_DECLINED = 'D';

    /**
     * Set visitor's ID
     *
     * @param mixed $visitorId
     *
     * @return PartnerBoxIntegrationService
     */
    public function setVisitorId($visitorId): self;

    /**
     * Send event
     *
     * @return mixed
     */
    public function sendEvent(string $eventName, array $data);

    /**
     * Get event by order id
     */
    public function getEvent(string $orderId): array;

    /**
     * Set status to transaction
     *
     * @return mixed
     */
    public function setTransactionStatus(string $orderId, string $status): bool;

    /**
     * Update order
     */
    public function updateEvent(string $orderId, array $data): bool;
}