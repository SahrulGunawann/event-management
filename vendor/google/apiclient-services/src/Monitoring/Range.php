<?php


namespace Google\Service\Monitoring;

class Range extends \Google\Model
{
  
  public $max;
  
  public $min;

  public function setMax($max)
  {
    $this->max = $max;
  }
  public function getMax()
  {
    return $this->max;
  }
  public function setMin($min)
  {
    $this->min = $min;
  }
  public function getMin()
  {
    return $this->min;
  }
}


class_alias(Range::class, 'Google_Service_Monitoring_Range');
