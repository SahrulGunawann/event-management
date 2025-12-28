<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1SearchRequestBoostSpecConditionBoostSpecBoostControlSpecControlPoint extends \Google\Model
{
  
  public $attributeValue;
  
  public $boostAmount;

  
  public function setAttributeValue($attributeValue)
  {
    $this->attributeValue = $attributeValue;
  }
  
  public function getAttributeValue()
  {
    return $this->attributeValue;
  }
  
  public function setBoostAmount($boostAmount)
  {
    $this->boostAmount = $boostAmount;
  }
  
  public function getBoostAmount()
  {
    return $this->boostAmount;
  }
}


class_alias(GoogleCloudDiscoveryengineV1SearchRequestBoostSpecConditionBoostSpecBoostControlSpecControlPoint::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1SearchRequestBoostSpecConditionBoostSpecBoostControlSpecControlPoint');
