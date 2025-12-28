<?php


namespace Google\Service\AnalyticsData;

class DimensionValue extends \Google\Model
{
  
  public $value;

  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(DimensionValue::class, 'Google_Service_AnalyticsData_DimensionValue');
