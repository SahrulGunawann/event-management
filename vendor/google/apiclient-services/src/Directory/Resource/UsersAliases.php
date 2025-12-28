<?php


namespace Google\Service\Directory\Resource;

use Google\Service\Directory\Alias;
use Google\Service\Directory\Aliases;
use Google\Service\Directory\Channel;


class UsersAliases extends \Google\Service\Resource
{
  
  public function delete($userKey, $alias, $optParams = [])
  {
    $params = ['userKey' => $userKey, 'alias' => $alias];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function insert($userKey, Alias $postBody, $optParams = [])
  {
    $params = ['userKey' => $userKey, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Alias::class);
  }
  
  public function listUsersAliases($userKey, $optParams = [])
  {
    $params = ['userKey' => $userKey];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], Aliases::class);
  }
  
  public function watch($userKey, Channel $postBody, $optParams = [])
  {
    $params = ['userKey' => $userKey, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('watch', [$params], Channel::class);
  }
}


class_alias(UsersAliases::class, 'Google_Service_Directory_Resource_UsersAliases');
