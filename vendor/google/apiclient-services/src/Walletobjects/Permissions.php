<?php


namespace Google\Service\Walletobjects;

class Permissions extends \Google\Collection
{
  protected $collection_key = 'permissions';
  
  public $issuerId;
  protected $permissionsType = Permission::class;
  protected $permissionsDataType = 'array';

  
  public function setIssuerId($issuerId)
  {
    $this->issuerId = $issuerId;
  }
  
  public function getIssuerId()
  {
    return $this->issuerId;
  }
  
  public function setPermissions($permissions)
  {
    $this->permissions = $permissions;
  }
  
  public function getPermissions()
  {
    return $this->permissions;
  }
}


class_alias(Permissions::class, 'Google_Service_Walletobjects_Permissions');
