<?php


namespace Google\Service\AnalyticsData;

class MetricValue extends \Google\Model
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


class_alias(MetricValue::class, 'Google_Service_AnalyticsData_MetricValue');
