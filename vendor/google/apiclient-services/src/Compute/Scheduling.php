<?php


namespace Google\Service\Compute;

class Scheduling extends \Google\Collection
{
  
  public const INSTANCE_TERMINATION_ACTION_DELETE = 'DELETE';
  
  public const INSTANCE_TERMINATION_ACTION_INSTANCE_TERMINATION_ACTION_UNSPECIFIED = 'INSTANCE_TERMINATION_ACTION_UNSPECIFIED';
  
  public const INSTANCE_TERMINATION_ACTION_STOP = 'STOP';
  
  public const ON_HOST_MAINTENANCE_MIGRATE = 'MIGRATE';
  
  public const ON_HOST_MAINTENANCE_TERMINATE = 'TERMINATE';
  
  public const PROVISIONING_MODEL_FLEX_START = 'FLEX_START';
  
  public const PROVISIONING_MODEL_RESERVATION_BOUND = 'RESERVATION_BOUND';
  
  public const PROVISIONING_MODEL_SPOT = 'SPOT';
  
  public const PROVISIONING_MODEL_STANDARD = 'STANDARD';
  protected $collection_key = 'nodeAffinities';
  
  public $automaticRestart;
  
  public $availabilityDomain;
  
  public $hostErrorTimeoutSeconds;
  
  public $instanceTerminationAction;
  protected $localSsdRecoveryTimeoutType = Duration::class;
  protected $localSsdRecoveryTimeoutDataType = '';
  
  public $locationHint;
  protected $maxRunDurationType = Duration::class;
  protected $maxRunDurationDataType = '';
  
  public $minNodeCpus;
  protected $nodeAffinitiesType = SchedulingNodeAffinity::class;
  protected $nodeAffinitiesDataType = 'array';
  
  public $onHostMaintenance;
  protected $onInstanceStopActionType = SchedulingOnInstanceStopAction::class;
  protected $onInstanceStopActionDataType = '';
  
  public $preemptible;
  
  public $provisioningModel;
  
  public $skipGuestOsShutdown;
  
  public $terminationTime;

  
  public function setAutomaticRestart($automaticRestart)
  {
    $this->automaticRestart = $automaticRestart;
  }
  
  public function getAutomaticRestart()
  {
    return $this->automaticRestart;
  }
  
  public function setAvailabilityDomain($availabilityDomain)
  {
    $this->availabilityDomain = $availabilityDomain;
  }
  
  public function getAvailabilityDomain()
  {
    return $this->availabilityDomain;
  }
  
  public function setHostErrorTimeoutSeconds($hostErrorTimeoutSeconds)
  {
    $this->hostErrorTimeoutSeconds = $hostErrorTimeoutSeconds;
  }
  
  public function getHostErrorTimeoutSeconds()
  {
    return $this->hostErrorTimeoutSeconds;
  }
  
  public function setInstanceTerminationAction($instanceTerminationAction)
  {
    $this->instanceTerminationAction = $instanceTerminationAction;
  }
  
  public function getInstanceTerminationAction()
  {
    return $this->instanceTerminationAction;
  }
  
  public function setLocalSsdRecoveryTimeout(Duration $localSsdRecoveryTimeout)
  {
    $this->localSsdRecoveryTimeout = $localSsdRecoveryTimeout;
  }
  
  public function getLocalSsdRecoveryTimeout()
  {
    return $this->localSsdRecoveryTimeout;
  }
  
  public function setLocationHint($locationHint)
  {
    $this->locationHint = $locationHint;
  }
  
  public function getLocationHint()
  {
    return $this->locationHint;
  }
  
  public function setMaxRunDuration(Duration $maxRunDuration)
  {
    $this->maxRunDuration = $maxRunDuration;
  }
  
  public function getMaxRunDuration()
  {
    return $this->maxRunDuration;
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
  
  public function setOnInstanceStopAction(SchedulingOnInstanceStopAction $onInstanceStopAction)
  {
    $this->onInstanceStopAction = $onInstanceStopAction;
  }
  
  public function getOnInstanceStopAction()
  {
    return $this->onInstanceStopAction;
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
  
  public function setSkipGuestOsShutdown($skipGuestOsShutdown)
  {
    $this->skipGuestOsShutdown = $skipGuestOsShutdown;
  }
  
  public function getSkipGuestOsShutdown()
  {
    return $this->skipGuestOsShutdown;
  }
  
  public function setTerminationTime($terminationTime)
  {
    $this->terminationTime = $terminationTime;
  }
  
  public function getTerminationTime()
  {
    return $this->terminationTime;
  }
}


class_alias(Scheduling::class, 'Google_Service_Compute_Scheduling');
