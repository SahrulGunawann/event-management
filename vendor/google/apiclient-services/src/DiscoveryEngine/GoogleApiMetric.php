<?php


namespace Google\Service\DiscoveryEngine;

class GoogleApiMetric extends \Google\Model
{
  
  public $labels;
  
  public $type;

  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GoogleApiMetric::class, 'Google_Service_DiscoveryEngine_GoogleApiMetric');
