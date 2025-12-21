<?php


namespace Google\Service\AndroidPublisher;

class RegionalBasePlanConfig extends \Google\Model
{
  
  public $newSubscriberAvailability;
  protected $priceType = Money::class;
  protected $priceDataType = '';
  
  public $regionCode;

  
  public function setNewSubscriberAvailability($newSubscriberAvailability)
  {
    $this->newSubscriberAvailability = $newSubscriberAvailability;
  }
  
  public function getNewSubscriberAvailability()
  {
    return $this->newSubscriberAvailability;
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


class_alias(RegionalBasePlanConfig::class, 'Google_Service_AndroidPublisher_RegionalBasePlanConfig');
