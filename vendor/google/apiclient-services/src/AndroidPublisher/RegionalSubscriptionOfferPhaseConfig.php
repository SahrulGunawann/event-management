<?php


namespace Google\Service\AndroidPublisher;

class RegionalSubscriptionOfferPhaseConfig extends \Google\Model
{
  protected $absoluteDiscountType = Money::class;
  protected $absoluteDiscountDataType = '';
  protected $freeType = RegionalSubscriptionOfferPhaseFreePriceOverride::class;
  protected $freeDataType = '';
  protected $priceType = Money::class;
  protected $priceDataType = '';
  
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
  
  public function setFree(RegionalSubscriptionOfferPhaseFreePriceOverride $free)
  {
    $this->free = $free;
  }
  
  public function getFree()
  {
    return $this->free;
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
  public function setRelativeDiscount($relativeDiscount)
  {
    $this->relativeDiscount = $relativeDiscount;
  }
  public function getRelativeDiscount()
  {
    return $this->relativeDiscount;
  }
}


class_alias(RegionalSubscriptionOfferPhaseConfig::class, 'Google_Service_AndroidPublisher_RegionalSubscriptionOfferPhaseConfig');
