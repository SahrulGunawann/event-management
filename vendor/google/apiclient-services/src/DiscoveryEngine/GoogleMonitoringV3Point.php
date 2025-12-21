<?php


namespace Google\Service\DiscoveryEngine;

class GoogleMonitoringV3Point extends \Google\Model
{
  protected $intervalType = GoogleMonitoringV3TimeInterval::class;
  protected $intervalDataType = '';
  protected $valueType = GoogleMonitoringV3TypedValue::class;
  protected $valueDataType = '';

  
  public function setInterval(GoogleMonitoringV3TimeInterval $interval)
  {
    $this->interval = $interval;
  }
  
  public function getInterval()
  {
    return $this->interval;
  }
  
  public function setValue(GoogleMonitoringV3TypedValue $value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(GoogleMonitoringV3Point::class, 'Google_Service_DiscoveryEngine_GoogleMonitoringV3Point');
