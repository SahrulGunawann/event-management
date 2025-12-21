<?php


namespace Google\Service\Dfareporting;

class UserRolePermission extends \Google\Model
{
  
  public const AVAILABILITY_NOT_AVAILABLE_BY_DEFAULT = 'NOT_AVAILABLE_BY_DEFAULT';
  
  public const AVAILABILITY_ACCOUNT_BY_DEFAULT = 'ACCOUNT_BY_DEFAULT';
  
  public const AVAILABILITY_SUBACCOUNT_AND_ACCOUNT_BY_DEFAULT = 'SUBACCOUNT_AND_ACCOUNT_BY_DEFAULT';
  
  public const AVAILABILITY_ACCOUNT_ALWAYS = 'ACCOUNT_ALWAYS';
  
  public const AVAILABILITY_SUBACCOUNT_AND_ACCOUNT_ALWAYS = 'SUBACCOUNT_AND_ACCOUNT_ALWAYS';
  
  public const AVAILABILITY_USER_PROFILE_ONLY = 'USER_PROFILE_ONLY';
  
  public $availability;
  
  public $id;
  
  public $kind;
  
  public $name;
  
  public $permissionGroupId;

  
  public function setAvailability($availability)
  {
    $this->availability = $availability;
  }
  
  public function getAvailability()
  {
    return $this->availability;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPermissionGroupId($permissionGroupId)
  {
    $this->permissionGroupId = $permissionGroupId;
  }
  
  public function getPermissionGroupId()
  {
    return $this->permissionGroupId;
  }
}


class_alias(UserRolePermission::class, 'Google_Service_Dfareporting_UserRolePermission');
