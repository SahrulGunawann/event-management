<?php


namespace Google\Service\AnalyticsHub;

class TestIamPermissionsResponse extends \Google\Collection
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


class_alias(TestIamPermissionsResponse::class, 'Google_Service_AnalyticsHub_TestIamPermissionsResponse');
