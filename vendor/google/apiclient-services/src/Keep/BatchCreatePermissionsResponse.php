<?php


namespace Google\Service\Keep;

class BatchCreatePermissionsResponse extends \Google\Collection
{
  protected $collection_key = 'permissions';
  protected $permissionsType = Permission::class;
  protected $permissionsDataType = 'array';

  
  public function setPermissions($permissions)
  {
    $this->permissions = $permissions;
  }
  
  public function getPermissions()
  {
    return $this->permissions;
  }
}


class_alias(BatchCreatePermissionsResponse::class, 'Google_Service_Keep_BatchCreatePermissionsResponse');
