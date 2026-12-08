<?php

declare(strict_types=1);

namespace professionalweb\IntegrationHub\Postaffiliate\Models;

/**
 * Subsystem options
 * @package professionalweb\IntegrationHub\Postaffiliate\Models
 */
class UpdateEventOptions extends NewEventOptions
{

    /**
     * Get available fields for mapping
     */
    public function getAvailableFields(): array
    {
        return [
            'transaction_id' => 'transaction_id',
            'params' => 'params',
        ];
    }

    /**
     * Get array fields, that subsystem generates
     */
    public function getAvailableOutFields(): array
    {
        return [];
    }
}