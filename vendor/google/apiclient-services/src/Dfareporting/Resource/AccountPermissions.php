<?php


namespace Google\Service\Dfareporting\Resource;

use Google\Service\Dfareporting\AccountPermission;
use Google\Service\Dfareporting\AccountPermissionsListResponse;


class AccountPermissions extends \Google\Service\Resource
{
  
  public function get($profileId, $id, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], AccountPermission::class);
  }
  
  public function listAccountPermissions($profileId, $optParams = [])
  {
    $params = ['profileId' => $profileId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], AccountPermissionsListResponse::class);
  }
}


class_alias(AccountPermissions::class, 'Google_Service_Dfareporting_Resource_AccountPermissions');
