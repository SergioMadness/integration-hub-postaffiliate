<?php

declare(strict_types=1);

namespace professionalweb\IntegrationHub\Postaffiliate\Services;

use Illuminate\Support\Str;
use professionalweb\IntegrationHub\Postaffiliate\Exceptions\WrongCredentialsException;
use professionalweb\IntegrationHub\Postaffiliate\Interfaces\PartnerBoxIntegrationService as IPartnerBoxIntegrationService;

/**
 * Service for integration with PartnerBox
 * @package professionalweb\IntegrationHub\Postaffiliate\Services
 */
class PartnerBoxIntegrationService implements IPartnerBoxIntegrationService
{
    private ?\Gpf_Api_Session $session = null;

    private string $serverUrl = '';

    private string $saleUrl = '';

    private string $login = '';

    private string $password = '';

    private string $visitorId = '';

    private ?\Pap_Api_SaleTracker $saleTracker = null;

    private string $accountId = '';

    /**
     * Set status to transaction
     *
     * @return mixed
     * @throws WrongCredentialsException
     */
    public function setTransactionStatus(string $orderId, string $status): bool
    {
        return $this->updateEvent($orderId, [
            'status' => $status,
        ]);
    }

    /**
     * Update order
     *
     * @throws WrongCredentialsException
     */
    public function updateEvent(string $orderId, array $data): bool
    {
        $event = $this->getEvent($orderId);
        if (!empty($event) && isset($event['id'])) {
            try {
                $sale = new \Pap_Api_Transaction($this->session);
                $sale->setTransid($event['id']);
                if ($sale->load()) {
                    foreach ($data as $param => $value) {
                        $methodName = 'set' . Str::studly($param);
                        if (method_exists($sale, $methodName)) {
                            $sale->$methodName($value);
                        }
                    }
                    if ($sale->save()) {
                        return true;
                    }
                }
            } catch (\Exception $ex) {
                return false;
            }
        }

        return $this->sendEvent('', $data);
    }

    /**
     * Get event by order id
     *
     * @throws WrongCredentialsException
     */
    public function getEvent(string $orderId): array
    {
        $request = new \Pap_Api_TransactionsGrid($this->createSession());
        $request->addFilter('orderid', \Gpf_Data_Filter::EQUALS, $orderId);
        $request->sendNow();
        $grid = $request->getGrid();
        $recordSet = $grid->getRecordset();

        $rec = $recordSet->get(0);

        return $rec !== null ? $rec->getAttributes() : [];
    }

    /**
     * Create session
     *
     * @throws WrongCredentialsException
     */
    protected function createSession(): \Gpf_Api_Session
    {
        if ($this->session === null) {
            $this->session = new \Gpf_Api_Session($this->getServerUrl());
            if (!$this->session->login($this->getLogin(), $this->getPassword())) {
                throw new WrongCredentialsException();
            }
        }

        return $this->session;
    }

    /**
     * Get server url
     *
     * @return string
     */
    public function getServerUrl(): ?string
    {
        return $this->serverUrl;
    }

    /**
     * Set server url
     *
     * @return $this
     */
    public function setServerUrl(string $url): IPartnerBoxIntegrationService
    {
        $this->serverUrl = $url;

        return $this;
    }

    //<editor-fold desc="Getters and setters" defaultstate="collapsed">

    /**
     * Get login
     *
     * @return string
     */
    public function getLogin(): ?string
    {
        return $this->login;
    }

    /**
     * Set login
     *
     * @return $this
     */
    public function setLogin(string $login): IPartnerBoxIntegrationService
    {
        $this->login = $login;

        return $this;
    }

    /**
     * Get password
     *
     * @return string
     */
    public function getPassword(): ?string
    {
        return $this->password;
    }

    /**
     * Send event
     *
     * @return mixed
     */
    public function sendEvent(string $eventName, array $data)
    {
        $saleTracker = $this->createSaleTracker();
        $action = $saleTracker->createAction($eventName);
        foreach ($data as $param => $value) {
            $methodName = 'set' . Str::studly($param);
            if (method_exists($action, $methodName)) {
                $action->$methodName($value);
            } elseif (method_exists($saleTracker, $methodName)) {
                $saleTracker->$methodName($value);
            } elseif (method_exists($this, $methodName)) {
                $this->$methodName($value);
            }
        }

        $saleTracker->register();

        return true;
    }

    /**
     * Create sale tracker
     */
    protected function createSaleTracker(): \Pap_Api_SaleTracker
    {
        if ($this->saleTracker === null) {
            $this->saleTracker = new \Pap_Api_SaleTracker($this->getSaleUrl());
            $this->saleTracker->setAccountId($this->getAccountId());
            $this->saleTracker->setVisitorId($this->getVisitorId());
        }

        return $this->saleTracker;
    }

    /**
     * Get sale url
     */
    public function getSaleUrl(): string
    {
        return $this->saleUrl;
    }

    /**
     * Set sale url
     *
     * @return $this
     */
    public function setSaleUrl(string $saleUrl): self
    {
        $this->saleUrl = $saleUrl;

        return $this;
    }

    /**
     * Set account id
     *
     * @return int|string
     */
    public function getAccountId()
    {
        return $this->accountId;
    }

    /**
     * Set account id
     *
     * @param int|string $accountId
     *
     * @return PartnerBoxIntegrationService
     */
    public function setAccountId($accountId): self
    {
        $this->accountId = $accountId;

        return $this;
    }

    /**
     * Get visitor's ID
     *
     * @return int|string
     */
    public function getVisitorId()
    {
        return $this->visitorId;
    }

    /**
     * Set visitor's ID
     *
     * @param mixed $visitorId
     *
     * @return $this
     */
    public function setVisitorId($visitorId): IPartnerBoxIntegrationService
    {
        $this->visitorId = $visitorId;

        return $this;
    }

    /**
     * Set password
     *
     * @return $this
     */
    public function setPassword(string $password): IPartnerBoxIntegrationService
    {
        $this->password = $password;

        return $this;
    }


    //</editor-fold>
}