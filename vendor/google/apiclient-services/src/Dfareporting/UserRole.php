<?php


namespace Google\Service\Dfareporting;

class UserRole extends \Google\Collection
{
  protected $collection_key = 'permissions';
  
  public $accountId;
  
  public $defaultUserRole;
  
  public $id;
  
  public $kind;
  
  public $name;
  
  public $parentUserRoleId;
  protected $permissionsType = UserRolePermission::class;
  protected $permissionsDataType = 'array';
  
  public $subaccountId;

  
  public function setAccountId($accountId)
  {
    $this->accountId = $accountId;
  }
  
  public function getAccountId()
  {
    return $this->accountId;
  }
  
  public function setDefaultUserRole($defaultUserRole)
  {
    $this->defaultUserRole = $defaultUserRole;
  }
  
  public function getDefaultUserRole()
  {
    return $this->defaultUserRole;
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
  
  public function setParentUserRoleId($parentUserRoleId)
  {
    $this->parentUserRoleId = $parentUserRoleId;
  }
  
  public function getParentUserRoleId()
  {
    return $this->parentUserRoleId;
  }
  
  public function setPermissions($permissions)
  {
    $this->permissions = $permissions;
  }
  
  public function getPermissions()
  {
    return $this->permissions;
  }
  
  public function setSubaccountId($subaccountId)
  {
    $this->subaccountId = $subaccountId;
  }
  
  public function getSubaccountId()
  {
    return $this->subaccountId;
  }
}


class_alias(UserRole::class, 'Google_Service_Dfareporting_UserRole');
