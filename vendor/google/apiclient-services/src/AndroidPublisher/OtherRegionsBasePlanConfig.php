<?php


namespace Google\Service\AndroidPublisher;

class OtherRegionsBasePlanConfig extends \Google\Model
{
  protected $eurPriceType = Money::class;
  protected $eurPriceDataType = '';
  
  public $newSubscriberAvailability;
  protected $usdPriceType = Money::class;
  protected $usdPriceDataType = '';

  
  public function setEurPrice(Money $eurPrice)
  {
    $this->eurPrice = $eurPrice;
  }
  
  public function getEurPrice()
  {
    return $this->eurPrice;
  }
  
  public function setNewSubscriberAvailability($newSubscriberAvailability)
  {
    $this->newSubscriberAvailability = $newSubscriberAvailability;
  }
  
  public function getNewSubscriberAvailability()
  {
    return $this->newSubscriberAvailability;
  }
  
  public function setUsdPrice(Money $usdPrice)
  {
    $this->usdPrice = $usdPrice;
  }
  
  public function getUsdPrice()
  {
    return $this->usdPrice;
  }
}


class_alias(OtherRegionsBasePlanConfig::class, 'Google_Service_AndroidPublisher_OtherRegionsBasePlanConfig');
