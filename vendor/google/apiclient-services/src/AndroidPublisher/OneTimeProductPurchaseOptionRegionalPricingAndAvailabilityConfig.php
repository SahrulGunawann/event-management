<?php


namespace Google\Service\AndroidPublisher;

class OneTimeProductPurchaseOptionRegionalPricingAndAvailabilityConfig extends \Google\Model
{
  
  public const AVAILABILITY_AVAILABILITY_UNSPECIFIED = 'AVAILABILITY_UNSPECIFIED';
  
  public const AVAILABILITY_AVAILABLE = 'AVAILABLE';
  
  public const AVAILABILITY_NO_LONGER_AVAILABLE = 'NO_LONGER_AVAILABLE';
  
  public const AVAILABILITY_AVAILABLE_IF_RELEASED = 'AVAILABLE_IF_RELEASED';
  
  public const AVAILABILITY_AVAILABLE_FOR_OFFERS_ONLY = 'AVAILABLE_FOR_OFFERS_ONLY';
  
  public $availability;
  protected $priceType = Money::class;
  protected $priceDataType = '';
  
  public $regionCode;

  
  public function setAvailability($availability)
  {
    $this->availability = $availability;
  }
  
  public function getAvailability()
  {
    return $this->availability;
  }
  
  public function setPrice(Money $price)
  {
    $this->price = $price;
  }
  
  public function getPrice()
  {
    return $this->price;
  }
  
  public function setRegionCode($regionCode)
  {
    $this->regionCode = $regionCode;
  }
  
  public function getRegionCode()
  {
    return $this->regionCode;
  }
}


class_alias(OneTimeProductPurchaseOptionRegionalPricingAndAvailabilityConfig::class, 'Google_Service_AndroidPublisher_OneTimeProductPurchaseOptionRegionalPricingAndAvailabilityConfig');
