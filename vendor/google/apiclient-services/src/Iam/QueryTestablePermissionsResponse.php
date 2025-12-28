<?php


namespace Google\Service\Iam;

class QueryTestablePermissionsResponse extends \Google\Collection
{
  protected $collection_key = 'permissions';
  
  public $nextPageToken;
  protected $permissionsType = Permission::class;
  protected $permissionsDataType = 'array';
  public $permissions;

  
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


class_alias(QueryTestablePermissionsResponse::class, 'Google_Service_Iam_QueryTestablePermissionsResponse');
