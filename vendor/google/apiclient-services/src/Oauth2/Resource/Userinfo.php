<?php


namespace Google\Service\Oauth2\Resource;

use Google\Service\Oauth2\Userinfo as UserinfoModel;


class Userinfo extends \Google\Service\Resource
{
  
  public function get($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], UserinfoModel::class);
  }
}


class_alias(Userinfo::class, 'Google_Service_Oauth2_Resource_Userinfo');
