<?php


namespace Google\Service\DeploymentManager;

class TestPermissionsRequest extends \Google\Collection
{
  protected $collection_key = 'permissions';
  
  public $permissions;

  
  public function setPermissions($permissions)
  {
    $this->permissions = $permissions;
  }
  
  public function getPermissions()
  {
    return $this->permissions;
  }
}


class_alias(TestPermissionsRequest::class, 'Google_Service_DeploymentManager_TestPermissionsRequest');
