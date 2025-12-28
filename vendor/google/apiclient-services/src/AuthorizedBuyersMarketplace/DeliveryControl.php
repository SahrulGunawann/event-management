<?php


namespace Google\Service\AuthorizedBuyersMarketplace;

class DeliveryControl extends \Google\Collection
{
  
  public const COMPANION_DELIVERY_TYPE_COMPANION_DELIVERY_TYPE_UNSPECIFIED = 'COMPANION_DELIVERY_TYPE_UNSPECIFIED';
  
  public const COMPANION_DELIVERY_TYPE_DELIVERY_OPTIONAL = 'DELIVERY_OPTIONAL';
  
  public const COMPANION_DELIVERY_TYPE_DELIVERY_AT_LEAST_ONE = 'DELIVERY_AT_LEAST_ONE';
  
  public const COMPANION_DELIVERY_TYPE_DELIVERY_ALL = 'DELIVERY_ALL';
  
  public const CREATIVE_ROTATION_TYPE_CREATIVE_ROTATION_TYPE_UNSPECIFIED = 'CREATIVE_ROTATION_TYPE_UNSPECIFIED';
  
  public const CREATIVE_ROTATION_TYPE_ROTATION_EVEN = 'ROTATION_EVEN';
  
  public const CREATIVE_ROTATION_TYPE_ROTATION_OPTIMIZED = 'ROTATION_OPTIMIZED';
  
  public const CREATIVE_ROTATION_TYPE_ROTATION_MANUAL = 'ROTATION_MANUAL';
  
  public const CREATIVE_ROTATION_TYPE_ROTATION_SEQUENTIAL = 'ROTATION_SEQUENTIAL';
  
  public const DELIVERY_RATE_TYPE_DELIVERY_RATE_TYPE_UNSPECIFIED = 'DELIVERY_RATE_TYPE_UNSPECIFIED';
  
  public const DELIVERY_RATE_TYPE_EVENLY = 'EVENLY';
  
  public const DELIVERY_RATE_TYPE_FRONT_LOADED = 'FRONT_LOADED';
  
  public const DELIVERY_RATE_TYPE_AS_FAST_AS_POSSIBLE = 'AS_FAST_AS_POSSIBLE';
  
  public const ROADBLOCKING_TYPE_ROADBLOCKING_TYPE_UNSPECIFIED = 'ROADBLOCKING_TYPE_UNSPECIFIED';
  
  public const ROADBLOCKING_TYPE_ONLY_ONE = 'ONLY_ONE';
  
  public const ROADBLOCKING_TYPE_ONE_OR_MORE = 'ONE_OR_MORE';
  
  public const ROADBLOCKING_TYPE_AS_MANY_AS_POSSIBLE = 'AS_MANY_AS_POSSIBLE';
  
  public const ROADBLOCKING_TYPE_ALL_ROADBLOCK = 'ALL_ROADBLOCK';
  
  public const ROADBLOCKING_TYPE_CREATIVE_SET = 'CREATIVE_SET';
  protected $collection_key = 'frequencyCap';
  
  public $companionDeliveryType;
  
  public $creativeRotationType;
  
  public $deliveryRateType;
  protected $frequencyCapType = FrequencyCap::class;
  protected $frequencyCapDataType = 'array';
  
  public $roadblockingType;

  
  public function setCompanionDeliveryType($companionDeliveryType)
  {
    $this->companionDeliveryType = $companionDeliveryType;
  }
  
  public function getCompanionDeliveryType()
  {
    return $this->companionDeliveryType;
  }
  
  public function setCreativeRotationType($creativeRotationType)
  {
    $this->creativeRotationType = $creativeRotationType;
  }
  
  public function getCreativeRotationType()
  {
    return $this->creativeRotationType;
  }
  
  public function setDeliveryRateType($deliveryRateType)
  {
    $this->deliveryRateType = $deliveryRateType;
  }
  
  public function getDeliveryRateType()
  {
    return $this->deliveryRateType;
  }
  
  public function setFrequencyCap($frequencyCap)
  {
    $this->frequencyCap = $frequencyCap;
  }
  
  public function getFrequencyCap()
  {
    return $this->frequencyCap;
  }
  
  public function setRoadblockingType($roadblockingType)
  {
    $this->roadblockingType = $roadblockingType;
  }
  
  public function getRoadblockingType()
  {
    return $this->roadblockingType;
  }
}


class_alias(DeliveryControl::class, 'Google_Service_AuthorizedBuyersMarketplace_DeliveryControl');
