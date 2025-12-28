<?php


namespace Google\Service\AndroidPublisher;

class OtherRegionsSubscriptionOfferConfig extends \Google\Model
{
  
  public $otherRegionsNewSubscriberAvailability;

  
  public function setOtherRegionsNewSubscriberAvailability($otherRegionsNewSubscriberAvailability)
  {
    $this->otherRegionsNewSubscriberAvailability = $otherRegionsNewSubscriberAvailability;
  }
  
  public function getOtherRegionsNewSubscriberAvailability()
  {
    return $this->otherRegionsNewSubscriberAvailability;
  }
}


class_alias(OtherRegionsSubscriptionOfferConfig::class, 'Google_Service_AndroidPublisher_OtherRegionsSubscriptionOfferConfig');
