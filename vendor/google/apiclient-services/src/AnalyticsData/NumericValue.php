<?php


namespace Google\Service\AnalyticsData;

class NumericValue extends \Google\Model
{
  
  public $doubleValue;
  
  public $int64Value;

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
}


class_alias(NumericValue::class, 'Google_Service_AnalyticsData_NumericValue');
