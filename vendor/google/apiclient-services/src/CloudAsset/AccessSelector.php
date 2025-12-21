<?php


namespace Google\Service\CloudAsset;

class AccessSelector extends \Google\Collection
{
  protected $collection_key = 'roles';
  
  public $permissions;
  
  public $roles;

  
  public function setPermissions($permissions)
  {
    $this->permissions = $permissions;
  }
  
  public function getPermissions()
  {
    return $this->permissions;
  }
  
  public function setRoles($roles)
  {
    $this->roles = $roles;
  }
  
  public function getRoles()
  {
    return $this->roles;
  }
}


class_alias(AccessSelector::class, 'Google_Service_CloudAsset_AccessSelector');
