<?php


namespace Google\Service\Iam;

class ListRolesResponse extends \Google\Collection
{
  protected $collection_key = 'roles';
  
  public $nextPageToken;
  protected $rolesType = Role::class;
  protected $rolesDataType = 'array';
  public $roles;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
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


class_alias(ListRolesResponse::class, 'Google_Service_Iam_ListRolesResponse');
