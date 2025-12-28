<?php


namespace Google\Service\Iam;

class CreateRoleRequest extends \Google\Model
{
  protected $roleType = Role::class;
  protected $roleDataType = '';
  public $role;
  
  public $roleId;

  
  public function setRole(Role $role)
  {
    $this->role = $role;
  }
  
  public function getRole()
  {
    return $this->role;
  }
  
  public function setRoleId($roleId)
  {
    $this->roleId = $roleId;
  }
  
  public function getRoleId()
  {
    return $this->roleId;
  }
}


class_alias(CreateRoleRequest::class, 'Google_Service_Iam_CreateRoleRequest');
