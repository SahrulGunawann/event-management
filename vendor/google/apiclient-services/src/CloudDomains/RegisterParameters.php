<?php


namespace Google\Service\CloudDomains;

class RegisterParameters extends \Google\Collection
{
  
  public const AVAILABILITY_AVAILABILITY_UNSPECIFIED = 'AVAILABILITY_UNSPECIFIED';
  
  public const AVAILABILITY_AVAILABLE = 'AVAILABLE';
  
  public const AVAILABILITY_UNAVAILABLE = 'UNAVAILABLE';
  
  public const AVAILABILITY_UNSUPPORTED = 'UNSUPPORTED';
  
  public const AVAILABILITY_UNKNOWN = 'UNKNOWN';
  protected $collection_key = 'supportedPrivacy';
  
  public $availability;
  
  public $domainName;
  
  public $domainNotices;
  
  public $supportedPrivacy;
  protected $yearlyPriceType = Money::class;
  protected $yearlyPriceDataType = '';

  
  public function setAvailability($availability)
  {
    $this->availability = $availability;
  }
  
  public function getAvailability()
  {
    return $this->availability;
  }
  
  public function setDomainName($domainName)
  {
    $this->domainName = $domainName;
  }
  
  public function getDomainName()
  {
    return $this->domainName;
  }
  
  public function setDomainNotices($domainNotices)
  {
    $this->domainNotices = $domainNotices;
  }
  
  public function getDomainNotices()
  {
    return $this->domainNotices;
  }
  
  public function setSupportedPrivacy($supportedPrivacy)
  {
    $this->supportedPrivacy = $supportedPrivacy;
  }
  
  public function getSupportedPrivacy()
  {
    return $this->supportedPrivacy;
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


class_alias(RegisterParameters::class, 'Google_Service_CloudDomains_RegisterParameters');
