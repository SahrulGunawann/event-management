<?php


namespace Google\Service\Dfareporting\Resource;

use Google\Service\Dfareporting\AccountPermissionGroup;
use Google\Service\Dfareporting\AccountPermissionGroupsListResponse;


class AccountPermissionGroups extends \Google\Service\Resource
{
  
  public function get($profileId, $id, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], AccountPermissionGroup::class);
  }
  
  public function listAccountPermissionGroups($profileId, $optParams = [])
  {
    $params = ['profileId' => $profileId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], AccountPermissionGroupsListResponse::class);
  }
}


class_alias(AccountPermissionGroups::class, 'Google_Service_Dfareporting_Resource_AccountPermissionGroups');
