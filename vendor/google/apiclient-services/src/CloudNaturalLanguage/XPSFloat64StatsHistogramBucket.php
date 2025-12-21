<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSFloat64StatsHistogramBucket extends \Google\Model
{
  
  public $count;
  
  public $max;
  
  public $min;

  
  public function setCount($count)
  {
    $this->count = $count;
  }
  
  public function getCount()
  {
    return $this->count;
  }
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


class_alias(XPSFloat64StatsHistogramBucket::class, 'Google_Service_CloudNaturalLanguage_XPSFloat64StatsHistogramBucket');
