<?php


namespace Google\Service\Dfareporting;

class UserRolePermissionGroupsListResponse extends \Google\Collection
{
  protected $collection_key = 'userRolePermissionGroups';
  
  public $kind;
  protected $userRolePermissionGroupsType = UserRolePermissionGroup::class;
  protected $userRolePermissionGroupsDataType = 'array';

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setUserRolePermissionGroups($userRolePermissionGroups)
  {
    $this->userRolePermissionGroups = $userRolePermissionGroups;
  }
  
  public function getUserRolePermissionGroups()
  {
    return $this->userRolePermissionGroups;
  }
}


class_alias(UserRolePermissionGroupsListResponse::class, 'Google_Service_Dfareporting_UserRolePermissionGroupsListResponse');
