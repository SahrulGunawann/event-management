<?php


namespace Google\Service\ManagedKafka;

class Connector extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_UNASSIGNED = 'UNASSIGNED';
  
  public const STATE_RUNNING = 'RUNNING';
  
  public const STATE_PAUSED = 'PAUSED';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_RESTARTING = 'RESTARTING';
  
  public const STATE_STOPPED = 'STOPPED';
  
  public $configs;
  
  public $name;
  
  public $state;
  protected $taskRestartPolicyType = TaskRetryPolicy::class;
  protected $taskRestartPolicyDataType = '';

  
  public function setConfigs($configs)
  {
    $this->configs = $configs;
  }
  
  public function getConfigs()
  {
    return $this->configs;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setTaskRestartPolicy(TaskRetryPolicy $taskRestartPolicy)
  {
    $this->taskRestartPolicy = $taskRestartPolicy;
  }
  
  public function getTaskRestartPolicy()
  {
    return $this->taskRestartPolicy;
  }
}


class_alias(Connector::class, 'Google_Service_ManagedKafka_Connector');
