<?php


namespace Google\Service\Compute;

class InstanceManagedByIgmErrorInstanceActionDetails extends \Google\Model
{
  
  public const ACTION_ABANDONING = 'ABANDONING';
  
  public const ACTION_CREATING = 'CREATING';
  
  public const ACTION_CREATING_WITHOUT_RETRIES = 'CREATING_WITHOUT_RETRIES';
  
  public const ACTION_DELETING = 'DELETING';
  
  public const ACTION_NONE = 'NONE';
  
  public const ACTION_RECREATING = 'RECREATING';
  
  public const ACTION_REFRESHING = 'REFRESHING';
  
  public const ACTION_RESTARTING = 'RESTARTING';
  
  public const ACTION_RESUMING = 'RESUMING';
  
  public const ACTION_STARTING = 'STARTING';
  
  public const ACTION_STOPPING = 'STOPPING';
  
  public const ACTION_SUSPENDING = 'SUSPENDING';
  
  public const ACTION_VERIFYING = 'VERIFYING';
  
  public $action;
  
  public $instance;
  protected $versionType = ManagedInstanceVersion::class;
  protected $versionDataType = '';

  
  public function setAction($action)
  {
    $this->action = $action;
  }
  
  public function getAction()
  {
    return $this->action;
  }
  
  public function setInstance($instance)
  {
    $this->instance = $instance;
  }
  
  public function getInstance()
  {
    return $this->instance;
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


class_alias(InstanceManagedByIgmErrorInstanceActionDetails::class, 'Google_Service_Compute_InstanceManagedByIgmErrorInstanceActionDetails');
