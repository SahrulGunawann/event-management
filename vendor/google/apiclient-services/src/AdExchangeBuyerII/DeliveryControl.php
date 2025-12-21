<?php


namespace Google\Service\AdExchangeBuyerII;

class DeliveryControl extends \Google\Collection
{
  
  public const CREATIVE_BLOCKING_LEVEL_CREATIVE_BLOCKING_LEVEL_UNSPECIFIED = 'CREATIVE_BLOCKING_LEVEL_UNSPECIFIED';
  
  public const CREATIVE_BLOCKING_LEVEL_PUBLISHER_BLOCKING_RULES = 'PUBLISHER_BLOCKING_RULES';
  
  public const CREATIVE_BLOCKING_LEVEL_ADX_POLICY_BLOCKING_ONLY = 'ADX_POLICY_BLOCKING_ONLY';
  
  public const DELIVERY_RATE_TYPE_DELIVERY_RATE_TYPE_UNSPECIFIED = 'DELIVERY_RATE_TYPE_UNSPECIFIED';
  
  public const DELIVERY_RATE_TYPE_EVENLY = 'EVENLY';
  
  public const DELIVERY_RATE_TYPE_FRONT_LOADED = 'FRONT_LOADED';
  
  public const DELIVERY_RATE_TYPE_AS_FAST_AS_POSSIBLE = 'AS_FAST_AS_POSSIBLE';
  protected $collection_key = 'frequencyCaps';
  
  public $creativeBlockingLevel;
  
  public $deliveryRateType;
  protected $frequencyCapsType = FrequencyCap::class;
  protected $frequencyCapsDataType = 'array';

  
  public function setCreativeBlockingLevel($creativeBlockingLevel)
  {
    $this->creativeBlockingLevel = $creativeBlockingLevel;
  }
  
  public function getCreativeBlockingLevel()
  {
    return $this->creativeBlockingLevel;
  }
  
  public function setDeliveryRateType($deliveryRateType)
  {
    $this->deliveryRateType = $deliveryRateType;
  }
  
  public function getDeliveryRateType()
  {
    return $this->deliveryRateType;
  }
  
  public function setFrequencyCaps($frequencyCaps)
  {
    $this->frequencyCaps = $frequencyCaps;
  }
  
  public function getFrequencyCaps()
  {
    return $this->frequencyCaps;
  }
}


class_alias(DeliveryControl::class, 'Google_Service_AdExchangeBuyerII_DeliveryControl');
