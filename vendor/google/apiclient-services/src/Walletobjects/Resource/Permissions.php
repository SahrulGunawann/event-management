<?php


namespace Google\Service\Walletobjects\Resource;

use Google\Service\Walletobjects\Permissions as PermissionsModel;


class Permissions extends \Google\Service\Resource
{
  
  public function get($resourceId, $optParams = [])
  {
    $params = ['resourceId' => $resourceId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], PermissionsModel::class);
  }
  
  public function update($resourceId, PermissionsModel $postBody, $optParams = [])
  {
    $params = ['resourceId' => $resourceId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], PermissionsModel::class);
  }
}


class_alias(Permissions::class, 'Google_Service_Walletobjects_Resource_Permissions');
