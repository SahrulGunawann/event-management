<?php


namespace Google\Service\TagManager;

class ListUserPermissionsResponse extends \Google\Collection
{
  protected $collection_key = 'userPermission';
  
  public $nextPageToken;
  protected $userPermissionType = UserPermission::class;
  protected $userPermissionDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setUserPermission($userPermission)
  {
    $this->userPermission = $userPermission;
  }
  
  public function getUserPermission()
  {
    return $this->userPermission;
  }
}


class_alias(ListUserPermissionsResponse::class, 'Google_Service_TagManager_ListUserPermissionsResponse');
