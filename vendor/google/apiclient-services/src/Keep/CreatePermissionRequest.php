<?php


namespace Google\Service\Keep;

class CreatePermissionRequest extends \Google\Model
{
  
  public $parent;
  protected $permissionType = Permission::class;
  protected $permissionDataType = '';

  
  public function setParent($parent)
  {
    $this->parent = $parent;
  }
  
  public function getParent()
  {
    return $this->parent;
  }
  
  public function setPermission(Permission $permission)
  {
    $this->permission = $permission;
  }
  
  public function getPermission()
  {
    return $this->permission;
  }
}


class_alias(CreatePermissionRequest::class, 'Google_Service_Keep_CreatePermissionRequest');
