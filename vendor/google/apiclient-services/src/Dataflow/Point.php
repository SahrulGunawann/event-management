<?php


namespace Google\Service\Dataflow;

class Point extends \Google\Model
{
  
  public $time;
  
  public $value;

  
  public function setTime($time)
  {
    $this->time = $time;
  }
  
  public function getTime()
  {
    return $this->time;
  }
  public function setValue($value)
  {
    $this->value = $value;
  }
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(Point::class, 'Google_Service_Dataflow_Point');
