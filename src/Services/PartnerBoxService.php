<?php

declare(strict_types=1);

namespace professionalweb\IntegrationHub\Postaffiliate\Services;

use Illuminate\Support\Str;
use professionalweb\IntegrationHub\Postaffiliate\Interfaces\PartnerBoxIntegrationService;
use professionalweb\IntegrationHub\Postaffiliate\Interfaces\PartnerBoxService as IPartnerBoxService;

/**
 * Service to work with Post Affiliate Network (https://www.postaffiliatepro.com/)
 * @package professionalweb\IntegrationHub\Postaffiliate\Services
 */
class PartnerBoxService implements IPartnerBoxService
{
    private PartnerBoxIntegrationService $integrationService;

    private string $eventName;

    public function __construct(PartnerBoxIntegrationService $partnerBoxIntegrationService)
    {
        $this->setIntegrationService($partnerBoxIntegrationService);
    }

    /**
     * Send event
     */
    public function sendEvent(array $data): string
    {
        $response = $this->getIntegrationService()
            ->sendEvent($this->getEventName(), $data);

        return $response;
    }

    /**
     * Get integration service
     */
    public function getIntegrationService(): PartnerBoxIntegrationService
    {
        return $this->integrationService;
    }

    /**
     * Set integration service
     *
     * @return $this
     */
    public function setIntegrationService(PartnerBoxIntegrationService $integrationService): self
    {
        $this->integrationService = $integrationService;

        return $this;
    }

    public function getEventName(): string
    {
        return $this->eventName;
    }

    /**
     * @return $this
     */
    public function setEventName(string $eventName): self
    {
        $this->eventName = $eventName;

        return $this;
    }

    /**
     * Get event
     */
    public function getEvent(string $orderId): array
    {
        $response = $this->getIntegrationService()
            ->getEvent($orderId);

        return $response;
    }

    //<editor-fold desc="Getters and setters" defaultstate="collapsed">

    /**
     * Approve transaction
     */
    public function approveTransaction(string $transactionId): void
    {
        $this->getIntegrationService()->setTransactionStatus($transactionId, PartnerBoxIntegrationService::STATUS_APPROVED);
    }

    /**
     * Set status to transaction
     */
    public function setTransactionStatus(string $transactionId, string $transactionStatus): void
    {
        $this->getIntegrationService()->setTransactionStatus($transactionId, $transactionStatus);
    }

    /**
     * Decline transaction
     */
    public function declineTransaction(string $transactionId): void
    {
        $this->getIntegrationService()->setTransactionStatus($transactionId, PartnerBoxIntegrationService::STATUS_DECLINED);
    }

    /**
     * Update event
     */
    public function updateEvent(string $transactionId, array $data): void
    {
        $this->getIntegrationService()->updateEvent($transactionId, $data);
    }

    /**
     * Set service settings
     *
     * @return $this
     */
    public function setSettings(array $settings): IPartnerBoxService
    {
        $newIntegrationService = app(PartnerBoxIntegrationService::class);
        foreach ($settings as $key => $value) {
            $methodName = 'set' . Str::camel($key);
            if (method_exists($this, $methodName)) {
                $this->$methodName($value);
            } elseif (method_exists($newIntegrationService, $methodName)) {
                $newIntegrationService->$methodName($value);
            }
        }
        $this->setIntegrationService($newIntegrationService);

        return $this;
    }

    //</editor-fold>

}