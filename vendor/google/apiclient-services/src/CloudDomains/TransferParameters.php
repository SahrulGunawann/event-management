<?php


namespace Google\Service\CloudDomains;

class TransferParameters extends \Google\Collection
{
  
  public const TRANSFER_LOCK_STATE_TRANSFER_LOCK_STATE_UNSPECIFIED = 'TRANSFER_LOCK_STATE_UNSPECIFIED';
  
  public const TRANSFER_LOCK_STATE_UNLOCKED = 'UNLOCKED';
  
  public const TRANSFER_LOCK_STATE_LOCKED = 'LOCKED';
  protected $collection_key = 'supportedPrivacy';
  
  public $currentRegistrar;
  
  public $currentRegistrarUri;
  
  public $domainName;
  
  public $nameServers;
  
  public $supportedPrivacy;
  
  public $transferLockState;
  protected $yearlyPriceType = Money::class;
  protected $yearlyPriceDataType = '';

  
  public function setCurrentRegistrar($currentRegistrar)
  {
    $this->currentRegistrar = $currentRegistrar;
  }
  
  public function getCurrentRegistrar()
  {
    return $this->currentRegistrar;
  }
  
  public function setCurrentRegistrarUri($currentRegistrarUri)
  {
    $this->currentRegistrarUri = $currentRegistrarUri;
  }
  
  public function getCurrentRegistrarUri()
  {
    return $this->currentRegistrarUri;
  }
  
  public function setDomainName($domainName)
  {
    $this->domainName = $domainName;
  }
  
  public function getDomainName()
  {
    return $this->domainName;
  }
  
  public function setNameServers($nameServers)
  {
    $this->nameServers = $nameServers;
  }
  
  public function getNameServers()
  {
    return $this->nameServers;
  }
  
  public function setSupportedPrivacy($supportedPrivacy)
  {
    $this->supportedPrivacy = $supportedPrivacy;
  }
  
  public function getSupportedPrivacy()
  {
    return $this->supportedPrivacy;
  }
  
  public function setTransferLockState($transferLockState)
  {
    $this->transferLockState = $transferLockState;
  }
  
  public function getTransferLockState()
  {
    return $this->transferLockState;
  }
  
  public function setYearlyPrice(Money $yearlyPrice)
  {
    $this->yearlyPrice = $yearlyPrice;
  }
  
  public function getYearlyPrice()
  {
    return $this->yearlyPrice;
  }
}


class_alias(TransferParameters::class, 'Google_Service_CloudDomains_TransferParameters');
