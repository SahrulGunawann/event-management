<?php


namespace Google\Service\PolyService\Resource;

use Google\Service\PolyService\ListUserAssetsResponse;


class UsersAssets extends \Google\Service\Resource
{
  
  public function listUsersAssets($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListUserAssetsResponse::class);
  }
}


class_alias(UsersAssets::class, 'Google_Service_PolyService_Resource_UsersAssets');
