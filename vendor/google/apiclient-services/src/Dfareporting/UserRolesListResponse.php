<?php


namespace Google\Service\Dfareporting;

class UserRolesListResponse extends \Google\Collection
{
  protected $collection_key = 'userRoles';
  
  public $kind;
  
  public $nextPageToken;
  protected $userRolesType = UserRole::class;
  protected $userRolesDataType = 'array';

  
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
  
  public function setUserRoles($userRoles)
  {
    $this->userRoles = $userRoles;
  }
  
  public function getUserRoles()
  {
    return $this->userRoles;
  }
}


class_alias(UserRolesListResponse::class, 'Google_Service_Dfareporting_UserRolesListResponse');
