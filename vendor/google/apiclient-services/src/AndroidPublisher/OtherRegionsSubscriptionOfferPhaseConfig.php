<?php


namespace Google\Service\AndroidPublisher;

class OtherRegionsSubscriptionOfferPhaseConfig extends \Google\Model
{
  protected $absoluteDiscountsType = OtherRegionsSubscriptionOfferPhasePrices::class;
  protected $absoluteDiscountsDataType = '';
  protected $freeType = OtherRegionsSubscriptionOfferPhaseFreePriceOverride::class;
  protected $freeDataType = '';
  protected $otherRegionsPricesType = OtherRegionsSubscriptionOfferPhasePrices::class;
  protected $otherRegionsPricesDataType = '';
  
  public $relativeDiscount;

  
  public function setAbsoluteDiscounts(OtherRegionsSubscriptionOfferPhasePrices $absoluteDiscounts)
  {
    $this->absoluteDiscounts = $absoluteDiscounts;
  }
  
  public function getAbsoluteDiscounts()
  {
    return $this->absoluteDiscounts;
  }
  
  public function setFree(OtherRegionsSubscriptionOfferPhaseFreePriceOverride $free)
  {
    $this->free = $free;
  }
  
  public function getFree()
  {
    return $this->free;
  }
  
  public function setOtherRegionsPrices(OtherRegionsSubscriptionOfferPhasePrices $otherRegionsPrices)
  {
    $this->otherRegionsPrices = $otherRegionsPrices;
  }
  
  public function getOtherRegionsPrices()
  {
    return $this->otherRegionsPrices;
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


class_alias(OtherRegionsSubscriptionOfferPhaseConfig::class, 'Google_Service_AndroidPublisher_OtherRegionsSubscriptionOfferPhaseConfig');
