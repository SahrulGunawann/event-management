<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3BoostSpecConditionBoostSpecBoostControlSpecControlPoint extends \Google\Model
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


class_alias(GoogleCloudDialogflowCxV3BoostSpecConditionBoostSpecBoostControlSpecControlPoint::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3BoostSpecConditionBoostSpecBoostControlSpecControlPoint');
