<?php

declare(strict_types=1);

namespace professionalweb\IntegrationHub\Postaffiliate\Listeners;

use professionalweb\IntegrationHub\Postaffiliate\Interfaces\GetEventSubsystem;
use professionalweb\IntegrationHub\Postaffiliate\Interfaces\NewEventSubsystem;
use professionalweb\IntegrationHub\Postaffiliate\Interfaces\SetStatusSubsystem;
use professionalweb\IntegrationHub\Postaffiliate\Interfaces\UpdateEventSubsystem;
use professionalweb\IntegrationHub\IntegrationHubCommon\Interfaces\Services\Subsystem;
use professionalweb\IntegrationHub\IntegrationHubCommon\Interfaces\Events\EventToProcess;

class NewEventListener
{
    public function handle(EventToProcess $eventToProcess)
    {
        /** @var Subsystem $subsystem */
        $subsystem = null;
        switch ($eventToProcess->getProcessOptions()->getSubsystemId()) {
            case SetStatusSubsystem::POSTAFFILIATE_SET_STATUS:
                /** @var SetStatusSubsystem $subsystem */
                $subsystem = app(SetStatusSubsystem::class);
                break;
            case NewEventSubsystem::POSTAFFILIATE_NEW_TRANSACTION:
                /** @var NewEventSubsystem $subsystem */
                $subsystem = app(NewEventSubsystem::class);
                break;
            case GetEventSubsystem::POSTAFFILIATE_GET_TRANSACTION:
                /** @var GetEventSubsystem $subsystem */
                $subsystem = app(GetEventSubsystem::class);
                break;
            case UpdateEventSubsystem::POSTAFFILIATE_UPDATE_EVENT:
                /** @var UpdateEventSubsystem $subsystem */
                $subsystem = app(UpdateEventSubsystem::class);
                break;
        }

        if ($subsystem !== null) {
            return $subsystem->setProcessOptions($eventToProcess->getProcessOptions())->process($eventToProcess->getEventData());
        }
    }
}