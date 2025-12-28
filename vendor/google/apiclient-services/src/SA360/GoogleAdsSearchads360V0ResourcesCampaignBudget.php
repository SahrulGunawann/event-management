<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0ResourcesCampaignBudget extends \Google\Model
{
  
  public const DELIVERY_METHOD_UNSPECIFIED = 'UNSPECIFIED';
  
  public const DELIVERY_METHOD_UNKNOWN = 'UNKNOWN';
  
  public const DELIVERY_METHOD_STANDARD = 'STANDARD';
  
  public const DELIVERY_METHOD_ACCELERATED = 'ACCELERATED';
  
  public const PERIOD_UNSPECIFIED = 'UNSPECIFIED';
  
  public const PERIOD_UNKNOWN = 'UNKNOWN';
  
  public const PERIOD_DAILY = 'DAILY';
  
  public const PERIOD_FIXED_DAILY = 'FIXED_DAILY';
  
  public const PERIOD_CUSTOM_PERIOD = 'CUSTOM_PERIOD';
  
  public $amountMicros;
  
  public $deliveryMethod;
  
  public $period;
  
  public $resourceName;

  
  public function setAmountMicros($amountMicros)
  {
    $this->amountMicros = $amountMicros;
  }
  
  public function getAmountMicros()
  {
    return $this->amountMicros;
  }
  
  public function setDeliveryMethod($deliveryMethod)
  {
    $this->deliveryMethod = $deliveryMethod;
  }
  
  public function getDeliveryMethod()
  {
    return $this->deliveryMethod;
  }
  
  public function setPeriod($period)
  {
    $this->period = $period;
  }
  
  public function getPeriod()
  {
    return $this->period;
  }
  
  public function setResourceName($resourceName)
  {
    $this->resourceName = $resourceName;
  }
  
  public function getResourceName()
  {
    return $this->resourceName;
  }
}


class_alias(GoogleAdsSearchads360V0ResourcesCampaignBudget::class, 'Google_Service_SA360_GoogleAdsSearchads360V0ResourcesCampaignBudget');
