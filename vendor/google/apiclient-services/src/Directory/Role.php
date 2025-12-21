<?php


namespace Google\Service\Directory;

class Role extends \Google\Collection
{
  protected $collection_key = 'rolePrivileges';
  
  public $etag;
  
  public $isSuperAdminRole;
  
  public $isSystemRole;
  
  public $kind;
  
  public $roleDescription;
  
  public $roleId;
  
  public $roleName;
  protected $rolePrivilegesType = RoleRolePrivileges::class;
  protected $rolePrivilegesDataType = 'array';

  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setIsSuperAdminRole($isSuperAdminRole)
  {
    $this->isSuperAdminRole = $isSuperAdminRole;
  }
  
  public function getIsSuperAdminRole()
  {
    return $this->isSuperAdminRole;
  }
  
  public function setIsSystemRole($isSystemRole)
  {
    $this->isSystemRole = $isSystemRole;
  }
  
  public function getIsSystemRole()
  {
    return $this->isSystemRole;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setRoleDescription($roleDescription)
  {
    $this->roleDescription = $roleDescription;
  }
  
  public function getRoleDescription()
  {
    return $this->roleDescription;
  }
  
  public function setRoleId($roleId)
  {
    $this->roleId = $roleId;
  }
  
  public function getRoleId()
  {
    return $this->roleId;
  }
  
  public function setRoleName($roleName)
  {
    $this->roleName = $roleName;
  }
  
  public function getRoleName()
  {
    return $this->roleName;
  }
  
  public function setRolePrivileges($rolePrivileges)
  {
    $this->rolePrivileges = $rolePrivileges;
  }
  
  public function getRolePrivileges()
  {
    return $this->rolePrivileges;
  }
}


class_alias(Role::class, 'Google_Service_Directory_Role');
