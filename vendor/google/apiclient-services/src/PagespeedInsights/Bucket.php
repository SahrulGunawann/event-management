<?php


namespace Google\Service\PagespeedInsights;

class Bucket extends \Google\Model
{
  
  public $max;
  
  public $min;
  
  public $proportion;

  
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
  public function setProportion($proportion)
  {
    $this->proportion = $proportion;
  }
  public function getProportion()
  {
    return $this->proportion;
  }
}


class_alias(Bucket::class, 'Google_Service_PagespeedInsights_Bucket');
