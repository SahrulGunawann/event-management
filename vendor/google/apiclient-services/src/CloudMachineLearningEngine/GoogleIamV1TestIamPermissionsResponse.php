<?php


namespace Google\Service\CloudMachineLearningEngine;

class GoogleIamV1TestIamPermissionsResponse extends \Google\Collection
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


class_alias(GoogleIamV1TestIamPermissionsResponse::class, 'Google_Service_CloudMachineLearningEngine_GoogleIamV1TestIamPermissionsResponse');
