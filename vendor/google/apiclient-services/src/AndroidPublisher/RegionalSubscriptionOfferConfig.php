<?php


namespace Google\Service\AndroidPublisher;

class RegionalSubscriptionOfferConfig extends \Google\Model
{
  
  public $newSubscriberAvailability;
  
  public $regionCode;

  
  public function setNewSubscriberAvailability($newSubscriberAvailability)
  {
    $this->newSubscriberAvailability = $newSubscriberAvailability;
  }
  
  public function getNewSubscriberAvailability()
  {
    return $this->newSubscriberAvailability;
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


class_alias(RegionalSubscriptionOfferConfig::class, 'Google_Service_AndroidPublisher_RegionalSubscriptionOfferConfig');
