<?php


namespace Google\Service\SQLAdmin;

class TargetMetric extends \Google\Model
{
  
  public $metric;
  
  public $targetValue;

  
  public function setMetric($metric)
  {
    $this->metric = $metric;
  }
  
  public function getMetric()
  {
    return $this->metric;
  }
  
  public function setTargetValue($targetValue)
  {
    $this->targetValue = $targetValue;
  }
  
  public function getTargetValue()
  {
    return $this->targetValue;
  }
}


class_alias(TargetMetric::class, 'Google_Service_SQLAdmin_TargetMetric');
