<?php


namespace Google\Service\Compute;

class ManagedInstance extends \Google\Collection
{
  
  public const CURRENT_ACTION_ABANDONING = 'ABANDONING';
  
  public const CURRENT_ACTION_CREATING = 'CREATING';
  
  public const CURRENT_ACTION_CREATING_WITHOUT_RETRIES = 'CREATING_WITHOUT_RETRIES';
  
  public const CURRENT_ACTION_DELETING = 'DELETING';
  
  public const CURRENT_ACTION_NONE = 'NONE';
  
  public const CURRENT_ACTION_RECREATING = 'RECREATING';
  
  public const CURRENT_ACTION_REFRESHING = 'REFRESHING';
  
  public const CURRENT_ACTION_RESTARTING = 'RESTARTING';
  
  public const CURRENT_ACTION_RESUMING = 'RESUMING';
  
  public const CURRENT_ACTION_STARTING = 'STARTING';
  
  public const CURRENT_ACTION_STOPPING = 'STOPPING';
  
  public const CURRENT_ACTION_SUSPENDING = 'SUSPENDING';
  
  public const CURRENT_ACTION_VERIFYING = 'VERIFYING';
  
  public const INSTANCE_STATUS_DEPROVISIONING = 'DEPROVISIONING';
  
  public const INSTANCE_STATUS_PENDING = 'PENDING';
  
  public const INSTANCE_STATUS_PROVISIONING = 'PROVISIONING';
  
  public const INSTANCE_STATUS_REPAIRING = 'REPAIRING';
  
  public const INSTANCE_STATUS_RUNNING = 'RUNNING';
  
  public const INSTANCE_STATUS_STAGING = 'STAGING';
  
  public const INSTANCE_STATUS_STOPPED = 'STOPPED';
  
  public const INSTANCE_STATUS_STOPPING = 'STOPPING';
  
  public const INSTANCE_STATUS_SUSPENDED = 'SUSPENDED';
  
  public const INSTANCE_STATUS_SUSPENDING = 'SUSPENDING';
  
  public const INSTANCE_STATUS_TERMINATED = 'TERMINATED';
  protected $collection_key = 'instanceHealth';
  
  public $currentAction;
  
  public $id;
  
  public $instance;
  protected $instanceHealthType = ManagedInstanceInstanceHealth::class;
  protected $instanceHealthDataType = 'array';
  
  public $instanceStatus;
  protected $lastAttemptType = ManagedInstanceLastAttempt::class;
  protected $lastAttemptDataType = '';
  
  public $name;
  protected $preservedStateFromConfigType = PreservedState::class;
  protected $preservedStateFromConfigDataType = '';
  protected $preservedStateFromPolicyType = PreservedState::class;
  protected $preservedStateFromPolicyDataType = '';
  protected $propertiesFromFlexibilityPolicyType = ManagedInstancePropertiesFromFlexibilityPolicy::class;
  protected $propertiesFromFlexibilityPolicyDataType = '';
  protected $versionType = ManagedInstanceVersion::class;
  protected $versionDataType = '';

  
  public function setCurrentAction($currentAction)
  {
    $this->currentAction = $currentAction;
  }
  
  public function getCurrentAction()
  {
    return $this->currentAction;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setInstance($instance)
  {
    $this->instance = $instance;
  }
  
  public function getInstance()
  {
    return $this->instance;
  }
  
  public function setInstanceHealth($instanceHealth)
  {
    $this->instanceHealth = $instanceHealth;
  }
  
  public function getInstanceHealth()
  {
    return $this->instanceHealth;
  }
  
  public function setInstanceStatus($instanceStatus)
  {
    $this->instanceStatus = $instanceStatus;
  }
  
  public function getInstanceStatus()
  {
    return $this->instanceStatus;
  }
  
  public function setLastAttempt(ManagedInstanceLastAttempt $lastAttempt)
  {
    $this->lastAttempt = $lastAttempt;
  }
  
  public function getLastAttempt()
  {
    return $this->lastAttempt;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPreservedStateFromConfig(PreservedState $preservedStateFromConfig)
  {
    $this->preservedStateFromConfig = $preservedStateFromConfig;
  }
  
  public function getPreservedStateFromConfig()
  {
    return $this->preservedStateFromConfig;
  }
  
  public function setPreservedStateFromPolicy(PreservedState $preservedStateFromPolicy)
  {
    $this->preservedStateFromPolicy = $preservedStateFromPolicy;
  }
  
  public function getPreservedStateFromPolicy()
  {
    return $this->preservedStateFromPolicy;
  }
  
  public function setPropertiesFromFlexibilityPolicy(ManagedInstancePropertiesFromFlexibilityPolicy $propertiesFromFlexibilityPolicy)
  {
    $this->propertiesFromFlexibilityPolicy = $propertiesFromFlexibilityPolicy;
  }
  
  public function getPropertiesFromFlexibilityPolicy()
  {
    return $this->propertiesFromFlexibilityPolicy;
  }
  
  public function setVersion(ManagedInstanceVersion $version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(ManagedInstance::class, 'Google_Service_Compute_ManagedInstance');
