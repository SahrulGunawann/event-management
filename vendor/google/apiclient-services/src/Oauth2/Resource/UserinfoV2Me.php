<?php


namespace Google\Service\Oauth2\Resource;

use Google\Service\Oauth2\Userinfo as UserinfoModel;


class UserinfoV2Me extends \Google\Service\Resource
{
  
  public function get($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], UserinfoModel::class);
  }
}


class_alias(UserinfoV2Me::class, 'Google_Service_Oauth2_Resource_UserinfoV2Me');
