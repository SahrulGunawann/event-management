<?php


namespace Google\Service\Bigquery;

class IntRange extends \Google\Model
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


class_alias(IntRange::class, 'Google_Service_Bigquery_IntRange');
