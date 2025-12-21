<?php


namespace Google\Service\Dfareporting\Resource;

use Google\Service\Dfareporting\UserRolePermissionGroup;
use Google\Service\Dfareporting\UserRolePermissionGroupsListResponse;


class UserRolePermissionGroups extends \Google\Service\Resource
{
  
  public function get($profileId, $id, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], UserRolePermissionGroup::class);
  }
  
  public function listUserRolePermissionGroups($profileId, $optParams = [])
  {
    $params = ['profileId' => $profileId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], UserRolePermissionGroupsListResponse::class);
  }
}


class_alias(UserRolePermissionGroups::class, 'Google_Service_Dfareporting_Resource_UserRolePermissionGroups');
