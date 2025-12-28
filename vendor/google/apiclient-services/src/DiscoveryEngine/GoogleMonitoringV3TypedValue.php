<?php


namespace Google\Service\DiscoveryEngine;

class GoogleMonitoringV3TypedValue extends \Google\Model
{
  
  public $boolValue;
  protected $distributionValueType = GoogleApiDistribution::class;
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
  
  public function setDistributionValue(GoogleApiDistribution $distributionValue)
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


class_alias(GoogleMonitoringV3TypedValue::class, 'Google_Service_DiscoveryEngine_GoogleMonitoringV3TypedValue');
