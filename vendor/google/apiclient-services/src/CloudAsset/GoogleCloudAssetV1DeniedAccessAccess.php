<?php


namespace Google\Service\CloudAsset;

class GoogleCloudAssetV1DeniedAccessAccess extends \Google\Model
{
  
  public $permission;
  
  public $role;

  
  public function setPermission($permission)
  {
    $this->permission = $permission;
  }
  
  public function getPermission()
  {
    return $this->permission;
  }
  
  public function setRole($role)
  {
    $this->role = $role;
  }
  
  public function getRole()
  {
    return $this->role;
  }
}


class_alias(GoogleCloudAssetV1DeniedAccessAccess::class, 'Google_Service_CloudAsset_GoogleCloudAssetV1DeniedAccessAccess');
