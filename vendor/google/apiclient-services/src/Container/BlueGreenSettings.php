<?php


namespace Google\Service\Container;

class BlueGreenSettings extends \Google\Model
{
  protected $autoscaledRolloutPolicyType = AutoscaledRolloutPolicy::class;
  protected $autoscaledRolloutPolicyDataType = '';
  
  public $nodePoolSoakDuration;
  protected $standardRolloutPolicyType = StandardRolloutPolicy::class;
  protected $standardRolloutPolicyDataType = '';

  
  public function setAutoscaledRolloutPolicy(AutoscaledRolloutPolicy $autoscaledRolloutPolicy)
  {
    $this->autoscaledRolloutPolicy = $autoscaledRolloutPolicy;
  }
  
  public function getAutoscaledRolloutPolicy()
  {
    return $this->autoscaledRolloutPolicy;
  }
  
  public function setNodePoolSoakDuration($nodePoolSoakDuration)
  {
    $this->nodePoolSoakDuration = $nodePoolSoakDuration;
  }
  
  public function getNodePoolSoakDuration()
  {
    return $this->nodePoolSoakDuration;
  }
  
  public function setStandardRolloutPolicy(StandardRolloutPolicy $standardRolloutPolicy)
  {
    $this->standardRolloutPolicy = $standardRolloutPolicy;
  }
  
  public function getStandardRolloutPolicy()
  {
    return $this->standardRolloutPolicy;
  }
}


class_alias(BlueGreenSettings::class, 'Google_Service_Container_BlueGreenSettings');
