<?php


namespace Google\Service\NetworkManagement;

class TestIamPermissionsRequest extends \Google\Collection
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


class_alias(TestIamPermissionsRequest::class, 'Google_Service_NetworkManagement_TestIamPermissionsRequest');
