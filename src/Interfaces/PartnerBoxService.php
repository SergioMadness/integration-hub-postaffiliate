<?php

declare(strict_types=1);

namespace professionalweb\IntegrationHub\Postaffiliate\Interfaces;

interface PartnerBoxService
{
    /**
     * Set service settings
     *
     * @return $this
     */
    public function setSettings(array $settings): self;

    /**
     * Send event
     */
    public function sendEvent(array $data): string;

    /**
     * Get event by orderId
     */
    public function getEvent(string $orderId): array;

    /**
     * Approve transaction
     */
    public function approveTransaction(string $transactionId): void;

    /**
     * Decline transaction
     */
    public function declineTransaction(string $transactionId): void;

    /**
     * Set status to transaction
     */
    public function setTransactionStatus(string $transactionId, string $transactionStatus): void;

    /**
     * Update event
     */
    public function updateEvent(string $transactionId, array $data): void;
}