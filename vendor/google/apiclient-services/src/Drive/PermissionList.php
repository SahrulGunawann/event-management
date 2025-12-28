<?php


namespace Google\Service\Drive;

class PermissionList extends \Google\Collection
{
  protected $collection_key = 'permissions';
  
  public $kind;
  
  public $nextPageToken;
  protected $permissionsType = Permission::class;
  protected $permissionsDataType = 'array';

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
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


class_alias(PermissionList::class, 'Google_Service_Drive_PermissionList');
