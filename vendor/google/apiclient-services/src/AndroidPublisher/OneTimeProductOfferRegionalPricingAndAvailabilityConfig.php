<?php


namespace Google\Service\AndroidPublisher;

class OneTimeProductOfferRegionalPricingAndAvailabilityConfig extends \Google\Model
{
  
  public const AVAILABILITY_AVAILABILITY_UNSPECIFIED = 'AVAILABILITY_UNSPECIFIED';
  
  public const AVAILABILITY_AVAILABLE = 'AVAILABLE';
  
  public const AVAILABILITY_NO_LONGER_AVAILABLE = 'NO_LONGER_AVAILABLE';
  protected $absoluteDiscountType = Money::class;
  protected $absoluteDiscountDataType = '';
  
  public $availability;
  protected $noOverrideType = OneTimeProductOfferNoPriceOverrideOptions::class;
  protected $noOverrideDataType = '';
  
  public $regionCode;
  
  public $relativeDiscount;

  
  public function setAbsoluteDiscount(Money $absoluteDiscount)
  {
    $this->absoluteDiscount = $absoluteDiscount;
  }
  
  public function getAbsoluteDiscount()
  {
    return $this->absoluteDiscount;
  }
  
  public function setAvailability($availability)
  {
    $this->availability = $availability;
  }
  
  public function getAvailability()
  {
    return $this->availability;
  }
  
  public function setNoOverride(OneTimeProductOfferNoPriceOverrideOptions $noOverride)
  {
    $this->noOverride = $noOverride;
  }
  
  public function getNoOverride()
  {
    return $this->noOverride;
  }
  
  public function setRegionCode($regionCode)
  {
    $this->regionCode = $regionCode;
  }
  
  public function getRegionCode()
  {
    return $this->regionCode;
  }
  public function setRelativeDiscount($relativeDiscount)
  {
    $this->relativeDiscount = $relativeDiscount;
  }
  public function getRelativeDiscount()
  {
    return $this->relativeDiscount;
  }
}


class_alias(OneTimeProductOfferRegionalPricingAndAvailabilityConfig::class, 'Google_Service_AndroidPublisher_OneTimeProductOfferRegionalPricingAndAvailabilityConfig');
