<?php


namespace Google\Service\BigtableAdmin;

class AutoscalingLimits extends \Google\Model
{
  
  public $maxServeNodes;
  
  public $minServeNodes;

  
  public function setMaxServeNodes($maxServeNodes)
  {
    $this->maxServeNodes = $maxServeNodes;
  }
  
  public function getMaxServeNodes()
  {
    return $this->maxServeNodes;
  }
  
  public function setMinServeNodes($minServeNodes)
  {
    $this->minServeNodes = $minServeNodes;
  }
  
  public function getMinServeNodes()
  {
    return $this->minServeNodes;
  }
}


class_alias(AutoscalingLimits::class, 'Google_Service_BigtableAdmin_AutoscalingLimits');
