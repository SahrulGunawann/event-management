<?php


namespace Google\Service\CloudDomains;

class Domain extends \Google\Model
{
  
  public const RESOURCE_STATE_RESOURCE_STATE_UNSPECIFIED = 'RESOURCE_STATE_UNSPECIFIED';
  
  public const RESOURCE_STATE_IMPORTABLE = 'IMPORTABLE';
  
  public const RESOURCE_STATE_UNSUPPORTED = 'UNSUPPORTED';
  
  public const RESOURCE_STATE_SUSPENDED = 'SUSPENDED';
  
  public const RESOURCE_STATE_EXPIRED = 'EXPIRED';
  
  public const RESOURCE_STATE_DELETED = 'DELETED';
  
  public $domainName;
  
  public $resourceState;
  protected $yearlyPriceType = Money::class;
  protected $yearlyPriceDataType = '';

  
  public function setDomainName($domainName)
  {
    $this->domainName = $domainName;
  }
  
  public function getDomainName()
  {
    return $this->domainName;
  }
  
  public function setResourceState($resourceState)
  {
    $this->resourceState = $resourceState;
  }
  
  public function getResourceState()
  {
    return $this->resourceState;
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


class_alias(Domain::class, 'Google_Service_CloudDomains_Domain');
