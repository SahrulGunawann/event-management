<?php


namespace Google\Service\Dataproc;

class GkeNodePoolAutoscalingConfig extends \Google\Model
{
  
  public $maxNodeCount;
  
  public $minNodeCount;

  
  public function setMaxNodeCount($maxNodeCount)
  {
    $this->maxNodeCount = $maxNodeCount;
  }
  
  public function getMaxNodeCount()
  {
    return $this->maxNodeCount;
  }
  
  public function setMinNodeCount($minNodeCount)
  {
    $this->minNodeCount = $minNodeCount;
  }
  
  public function getMinNodeCount()
  {
    return $this->minNodeCount;
  }
}


class_alias(GkeNodePoolAutoscalingConfig::class, 'Google_Service_Dataproc_GkeNodePoolAutoscalingConfig');
