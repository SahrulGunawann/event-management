<?php


namespace Google\Service\AdExchangeBuyer;

class DeliveryControl extends \Google\Collection
{
  protected $collection_key = 'frequencyCaps';
  public $creativeBlockingLevel;
  public $deliveryRateType;
  protected $frequencyCapsType = DeliveryControlFrequencyCap::class;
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


class_alias(DeliveryControl::class, 'Google_Service_AdExchangeBuyer_DeliveryControl');
