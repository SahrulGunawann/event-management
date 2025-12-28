<?php


namespace Google\Service\Gmail\Resource;

use Google\Service\Gmail\Profile;
use Google\Service\Gmail\WatchRequest;
use Google\Service\Gmail\WatchResponse;


class Users extends \Google\Service\Resource
{
  
  public function getProfile($userId, $optParams = [])
  {
    $params = ['userId' => $userId];
    $params = array_merge($params, $optParams);
    return $this->call('getProfile', [$params], Profile::class);
  }
  
  public function stop($userId, $optParams = [])
  {
    $params = ['userId' => $userId];
    $params = array_merge($params, $optParams);
    return $this->call('stop', [$params]);
  }
  
  public function watch($userId, WatchRequest $postBody, $optParams = [])
  {
    $params = ['userId' => $userId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('watch', [$params], WatchResponse::class);
  }
}


class_alias(Users::class, 'Google_Service_Gmail_Resource_Users');
