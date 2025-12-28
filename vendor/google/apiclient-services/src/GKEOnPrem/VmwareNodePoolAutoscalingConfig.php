<?php


namespace Google\Service\GKEOnPrem;

class VmwareNodePoolAutoscalingConfig extends \Google\Model
{
  
  public $maxReplicas;
  
  public $minReplicas;

  
  public function setMaxReplicas($maxReplicas)
  {
    $this->maxReplicas = $maxReplicas;
  }
  
  public function getMaxReplicas()
  {
    return $this->maxReplicas;
  }
  
  public function setMinReplicas($minReplicas)
  {
    $this->minReplicas = $minReplicas;
  }
  
  public function getMinReplicas()
  {
    return $this->minReplicas;
  }
}


class_alias(VmwareNodePoolAutoscalingConfig::class, 'Google_Service_GKEOnPrem_VmwareNodePoolAutoscalingConfig');
