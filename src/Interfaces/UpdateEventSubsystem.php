<?php

declare(strict_types=1);

namespace professionalweb\IntegrationHub\Postaffiliate\Interfaces;

use professionalweb\IntegrationHub\IntegrationHubCommon\Interfaces\Services\Subsystem;

interface UpdateEventSubsystem extends Subsystem
{
    public const POSTAFFILIATE_UPDATE_EVENT = 'postaffiliate-update-event';
}