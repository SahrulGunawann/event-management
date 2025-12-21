<?php


namespace Google\Service\PubsubLite;

class DeliveryConfig extends \Google\Model
{
  
  public const DELIVERY_REQUIREMENT_DELIVERY_REQUIREMENT_UNSPECIFIED = 'DELIVERY_REQUIREMENT_UNSPECIFIED';
  
  public const DELIVERY_REQUIREMENT_DELIVER_IMMEDIATELY = 'DELIVER_IMMEDIATELY';
  
  public const DELIVERY_REQUIREMENT_DELIVER_AFTER_STORED = 'DELIVER_AFTER_STORED';
  
  public $deliveryRequirement;

  
  public function setDeliveryRequirement($deliveryRequirement)
  {
    $this->deliveryRequirement = $deliveryRequirement;
  }
  
  public function getDeliveryRequirement()
  {
    return $this->deliveryRequirement;
  }
}


class_alias(DeliveryConfig::class, 'Google_Service_PubsubLite_DeliveryConfig');
