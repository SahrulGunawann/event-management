<?php


namespace Google\Service\Gmail\Resource;

use Google\Service\Gmail\Delegate;
use Google\Service\Gmail\ListDelegatesResponse;


class UsersSettingsDelegates extends \Google\Service\Resource
{
  
  public function create($userId, Delegate $postBody, $optParams = [])
  {
    $params = ['userId' => $userId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], Delegate::class);
  }
  
  public function delete($userId, $delegateEmail, $optParams = [])
  {
    $params = ['userId' => $userId, 'delegateEmail' => $delegateEmail];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function get($userId, $delegateEmail, $optParams = [])
  {
    $params = ['userId' => $userId, 'delegateEmail' => $delegateEmail];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Delegate::class);
  }
  
  public function listUsersSettingsDelegates($userId, $optParams = [])
  {
    $params = ['userId' => $userId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListDelegatesResponse::class);
  }
}


class_alias(UsersSettingsDelegates::class, 'Google_Service_Gmail_Resource_UsersSettingsDelegates');
