<?php


namespace Google\Service\GameServices;

class AuthorizationLoggingOptions extends \Google\Model
{
  
  public $permissionType;

  
  public function setPermissionType($permissionType)
  {
    $this->permissionType = $permissionType;
  }
  
  public function getPermissionType()
  {
    return $this->permissionType;
  }
}


class_alias(AuthorizationLoggingOptions::class, 'Google_Service_GameServices_AuthorizationLoggingOptions');
