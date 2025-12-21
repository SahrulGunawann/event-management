<?php


namespace Google\Service\Appengine;

class FeatureSettings extends \Google\Model
{
  
  public $splitHealthChecks;
  
  public $useContainerOptimizedOs;

  
  public function setSplitHealthChecks($splitHealthChecks)
  {
    $this->splitHealthChecks = $splitHealthChecks;
  }
  
  public function getSplitHealthChecks()
  {
    return $this->splitHealthChecks;
  }
  
  public function setUseContainerOptimizedOs($useContainerOptimizedOs)
  {
    $this->useContainerOptimizedOs = $useContainerOptimizedOs;
  }
  
  public function getUseContainerOptimizedOs()
  {
    return $this->useContainerOptimizedOs;
  }
}


class_alias(FeatureSettings::class, 'Google_Service_Appengine_FeatureSettings');
