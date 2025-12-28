<?php


namespace Google\Service\Backupdr;

class Scheduling extends \Google\Collection
{
  
  public const INSTANCE_TERMINATION_ACTION_INSTANCE_TERMINATION_ACTION_UNSPECIFIED = 'INSTANCE_TERMINATION_ACTION_UNSPECIFIED';
  
  public const INSTANCE_TERMINATION_ACTION_DELETE = 'DELETE';
  
  public const INSTANCE_TERMINATION_ACTION_STOP = 'STOP';
  
  public const ON_HOST_MAINTENANCE_ON_HOST_MAINTENANCE_UNSPECIFIED = 'ON_HOST_MAINTENANCE_UNSPECIFIED';
  
  public const ON_HOST_MAINTENANCE_TERMINATE = 'TERMINATE';
  
  public const ON_HOST_MAINTENANCE_MIGRATE = 'MIGRATE';
  
  public const PROVISIONING_MODEL_PROVISIONING_MODEL_UNSPECIFIED = 'PROVISIONING_MODEL_UNSPECIFIED';
  
  public const PROVISIONING_MODEL_STANDARD = 'STANDARD';
  
  public const PROVISIONING_MODEL_SPOT = 'SPOT';
  protected $collection_key = 'nodeAffinities';
  
  public $automaticRestart;
  
  public $instanceTerminationAction;
  protected $localSsdRecoveryTimeoutType = SchedulingDuration::class;
  protected $localSsdRecoveryTimeoutDataType = '';
  
  public $minNodeCpus;
  protected $nodeAffinitiesType = NodeAffinity::class;
  protected $nodeAffinitiesDataType = 'array';
  
  public $onHostMaintenance;
  
  public $preemptible;
  
  public $provisioningModel;

  
  public function setAutomaticRestart($automaticRestart)
  {
    $this->automaticRestart = $automaticRestart;
  }
  
  public function getAutomaticRestart()
  {
    return $this->automaticRestart;
  }
  
  public function setInstanceTerminationAction($instanceTerminationAction)
  {
    $this->instanceTerminationAction = $instanceTerminationAction;
  }
  
  public function getInstanceTerminationAction()
  {
    return $this->instanceTerminationAction;
  }
  
  public function setLocalSsdRecoveryTimeout(SchedulingDuration $localSsdRecoveryTimeout)
  {
    $this->localSsdRecoveryTimeout = $localSsdRecoveryTimeout;
  }
  
  public function getLocalSsdRecoveryTimeout()
  {
    return $this->localSsdRecoveryTimeout;
  }
  
  public function setMinNodeCpus($minNodeCpus)
  {
    $this->minNodeCpus = $minNodeCpus;
  }
  
  public function getMinNodeCpus()
  {
    return $this->minNodeCpus;
  }
  
  public function setNodeAffinities($nodeAffinities)
  {
    $this->nodeAffinities = $nodeAffinities;
  }
  
  public function getNodeAffinities()
  {
    return $this->nodeAffinities;
  }
  
  public function setOnHostMaintenance($onHostMaintenance)
  {
    $this->onHostMaintenance = $onHostMaintenance;
  }
  
  public function getOnHostMaintenance()
  {
    return $this->onHostMaintenance;
  }
  
  public function setPreemptible($preemptible)
  {
    $this->preemptible = $preemptible;
  }
  
  public function getPreemptible()
  {
    return $this->preemptible;
  }
  
  public function setProvisioningModel($provisioningModel)
  {
    $this->provisioningModel = $provisioningModel;
  }
  
  public function getProvisioningModel()
  {
    return $this->provisioningModel;
  }
}


class_alias(Scheduling::class, 'Google_Service_Backupdr_Scheduling');
