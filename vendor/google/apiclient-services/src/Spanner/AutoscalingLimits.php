<?php


namespace Google\Service\Spanner;

class AutoscalingLimits extends \Google\Model
{
  
  public $maxNodes;
  
  public $maxProcessingUnits;
  
  public $minNodes;
  
  public $minProcessingUnits;

  
  public function setMaxNodes($maxNodes)
  {
    $this->maxNodes = $maxNodes;
  }
  
  public function getMaxNodes()
  {
    return $this->maxNodes;
  }
  
  public function setMaxProcessingUnits($maxProcessingUnits)
  {
    $this->maxProcessingUnits = $maxProcessingUnits;
  }
  
  public function getMaxProcessingUnits()
  {
    return $this->maxProcessingUnits;
  }
  
  public function setMinNodes($minNodes)
  {
    $this->minNodes = $minNodes;
  }
  
  public function getMinNodes()
  {
    return $this->minNodes;
  }
  
  public function setMinProcessingUnits($minProcessingUnits)
  {
    $this->minProcessingUnits = $minProcessingUnits;
  }
  
  public function getMinProcessingUnits()
  {
    return $this->minProcessingUnits;
  }
}


class_alias(AutoscalingLimits::class, 'Google_Service_Spanner_AutoscalingLimits');
