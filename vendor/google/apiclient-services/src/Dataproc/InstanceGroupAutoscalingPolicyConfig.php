<?php


namespace Google\Service\Dataproc;

class InstanceGroupAutoscalingPolicyConfig extends \Google\Model
{
  
  public $maxInstances;
  
  public $minInstances;
  
  public $weight;

  
  public function setMaxInstances($maxInstances)
  {
    $this->maxInstances = $maxInstances;
  }
  
  public function getMaxInstances()
  {
    return $this->maxInstances;
  }
  
  public function setMinInstances($minInstances)
  {
    $this->minInstances = $minInstances;
  }
  
  public function getMinInstances()
  {
    return $this->minInstances;
  }
  
  public function setWeight($weight)
  {
    $this->weight = $weight;
  }
  
  public function getWeight()
  {
    return $this->weight;
  }
}


class_alias(InstanceGroupAutoscalingPolicyConfig::class, 'Google_Service_Dataproc_InstanceGroupAutoscalingPolicyConfig');
