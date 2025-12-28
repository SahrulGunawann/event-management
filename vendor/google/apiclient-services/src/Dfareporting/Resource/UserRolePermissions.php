<?php


namespace Google\Service\Dfareporting\Resource;

use Google\Service\Dfareporting\UserRolePermission;
use Google\Service\Dfareporting\UserRolePermissionsListResponse;


class UserRolePermissions extends \Google\Service\Resource
{
  
  public function get($profileId, $id, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], UserRolePermission::class);
  }
  
  public function listUserRolePermissions($profileId, $optParams = [])
  {
    $params = ['profileId' => $profileId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], UserRolePermissionsListResponse::class);
  }
}


class_alias(UserRolePermissions::class, 'Google_Service_Dfareporting_Resource_UserRolePermissions');
