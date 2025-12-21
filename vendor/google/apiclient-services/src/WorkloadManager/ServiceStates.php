<?php


namespace Google\Service\WorkloadManager;

class ServiceStates extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CONFIG_FAILURE = 'CONFIG_FAILURE';
  
  public const STATE_IAM_FAILURE = 'IAM_FAILURE';
  
  public const STATE_FUNCTIONALITY_FAILURE = 'FUNCTIONALITY_FAILURE';
  
  public const STATE_ENABLED = 'ENABLED';
  
  public const STATE_DISABLED = 'DISABLED';
  protected $collection_key = 'iamPermissions';
  protected $iamPermissionsType = IAMPermission::class;
  protected $iamPermissionsDataType = 'array';
  
  public $state;

  
  public function setIamPermissions($iamPermissions)
  {
    $this->iamPermissions = $iamPermissions;
  }
  
  public function getIamPermissions()
  {
    return $this->iamPermissions;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(ServiceStates::class, 'Google_Service_WorkloadManager_ServiceStates');
