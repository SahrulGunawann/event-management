<?php


namespace Google\Service\Monitoring;

class TypedValue extends \Google\Model
{
  
  public $boolValue;
  protected $distributionValueType = Distribution::class;
  protected $distributionValueDataType = '';
  
  public $doubleValue;
  
  public $int64Value;
  
  public $stringValue;

  
  public function setBoolValue($boolValue)
  {
    $this->boolValue = $boolValue;
  }
  
  public function getBoolValue()
  {
    return $this->boolValue;
  }
  
  public function setDistributionValue(Distribution $distributionValue)
  {
    $this->distributionValue = $distributionValue;
  }
  
  public function getDistributionValue()
  {
    return $this->distributionValue;
  }
  public function setDoubleValue($doubleValue)
  {
    $this->doubleValue = $doubleValue;
  }
  public function getDoubleValue()
  {
    return $this->doubleValue;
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


class_alias(TypedValue::class, 'Google_Service_Monitoring_TypedValue');
