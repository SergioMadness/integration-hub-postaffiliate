<?php

declare(strict_types=1);

namespace professionalweb\IntegrationHub\Postaffiliate\Interfaces;

use professionalweb\IntegrationHub\IntegrationHubCommon\Interfaces\Services\Subsystem;

interface SetStatusSubsystem extends Subsystem
{
    public const POSTAFFILIATE_SET_STATUS = 'postaffiliate-set-status';
}