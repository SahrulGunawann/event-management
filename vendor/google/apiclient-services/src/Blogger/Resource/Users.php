<?php


namespace Google\Service\Blogger\Resource;

use Google\Service\Blogger\User;


class Users extends \Google\Service\Resource
{
  
  public function get($userId, $optParams = [])
  {
    $params = ['userId' => $userId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], User::class);
  }
}


class_alias(Users::class, 'Google_Service_Blogger_Resource_Users');
