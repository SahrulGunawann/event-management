<?php


namespace Google\Service\Monitoring;

class Point extends \Google\Model
{
  protected $intervalType = TimeInterval::class;
  protected $intervalDataType = '';
  protected $valueType = TypedValue::class;
  protected $valueDataType = '';

  
  public function setInterval(TimeInterval $interval)
  {
    $this->interval = $interval;
  }
  
  public function getInterval()
  {
    return $this->interval;
  }
  
  public function setValue(TypedValue $value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(Point::class, 'Google_Service_Monitoring_Point');
