<?php


namespace Google\Service\PolyService\Resource;

use Google\Service\PolyService\ListLikedAssetsResponse;


class UsersLikedassets extends \Google\Service\Resource
{
  
  public function listUsersLikedassets($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListLikedAssetsResponse::class);
  }
}


class_alias(UsersLikedassets::class, 'Google_Service_PolyService_Resource_UsersLikedassets');
