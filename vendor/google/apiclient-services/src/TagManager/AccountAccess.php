<?php


namespace Google\Service\TagManager;

class AccountAccess extends \Google\Model
{
  public const PERMISSION_accountPermissionUnspecified = 'accountPermissionUnspecified';
  public const PERMISSION_noAccess = 'noAccess';
  public const PERMISSION_user = 'user';
  public const PERMISSION_admin = 'admin';
  
  public $permission;

  
  public function setPermission($permission)
  {
    $this->permission = $permission;
  }
  
  public function getPermission()
  {
    return $this->permission;
  }
}


class_alias(AccountAccess::class, 'Google_Service_TagManager_AccountAccess');
