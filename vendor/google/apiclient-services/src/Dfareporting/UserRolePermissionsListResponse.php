<?php


namespace Google\Service\Dfareporting;

class UserRolePermissionsListResponse extends \Google\Collection
{
  protected $collection_key = 'userRolePermissions';
  
  public $kind;
  protected $userRolePermissionsType = UserRolePermission::class;
  protected $userRolePermissionsDataType = 'array';

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setUserRolePermissions($userRolePermissions)
  {
    $this->userRolePermissions = $userRolePermissions;
  }
  
  public function getUserRolePermissions()
  {
    return $this->userRolePermissions;
  }
}


class_alias(UserRolePermissionsListResponse::class, 'Google_Service_Dfareporting_UserRolePermissionsListResponse');
