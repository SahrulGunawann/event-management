<?php


namespace Google\Service\CloudMachineLearningEngine;

class GoogleIamV1TestIamPermissionsRequest extends \Google\Collection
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


class_alias(GoogleIamV1TestIamPermissionsRequest::class, 'Google_Service_CloudMachineLearningEngine_GoogleIamV1TestIamPermissionsRequest');
