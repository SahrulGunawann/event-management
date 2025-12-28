<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0CommonValue extends \Google\Model
{
  
  public $booleanValue;
  
  public $doubleValue;
  
  public $floatValue;
  
  public $int64Value;
  
  public $stringValue;

  
  public function setBooleanValue($booleanValue)
  {
    $this->booleanValue = $booleanValue;
  }
  
  public function getBooleanValue()
  {
    return $this->booleanValue;
  }
  public function setDoubleValue($doubleValue)
  {
    $this->doubleValue = $doubleValue;
  }
  public function getDoubleValue()
  {
    return $this->doubleValue;
  }
  
  public function setFloatValue($floatValue)
  {
    $this->floatValue = $floatValue;
  }
  
  public function getFloatValue()
  {
    return $this->floatValue;
  }
  
  public function setInt64Value($int64Value)
  {
    $this->int64Value = $int64Value;
  }
  
  public function getInt64Value()
  {
    return $this->int64Value;
  }
  
  public function setStringValue($stringValue)
  {
    $this->stringValue = $stringValue;
  }
  
  public function getStringValue()
  {
    return $this->stringValue;
  }
}


class_alias(GoogleAdsSearchads360V0CommonValue::class, 'Google_Service_SA360_GoogleAdsSearchads360V0CommonValue');
