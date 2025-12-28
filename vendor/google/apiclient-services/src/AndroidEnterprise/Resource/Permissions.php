<?php


namespace Google\Service\AndroidEnterprise\Resource;

use Google\Service\AndroidEnterprise\Permission;


class Permissions extends \Google\Service\Resource
{
  
  public function get($permissionId, $optParams = [])
  {
    $params = ['permissionId' => $permissionId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Permission::class);
  }
}


class_alias(Permissions::class, 'Google_Service_AndroidEnterprise_Resource_Permissions');
