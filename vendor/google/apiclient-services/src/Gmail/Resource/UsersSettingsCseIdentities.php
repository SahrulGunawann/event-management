<?php


namespace Google\Service\Gmail\Resource;

use Google\Service\Gmail\CseIdentity;
use Google\Service\Gmail\ListCseIdentitiesResponse;


class UsersSettingsCseIdentities extends \Google\Service\Resource
{
  
  public function create($userId, CseIdentity $postBody, $optParams = [])
  {
    $params = ['userId' => $userId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], CseIdentity::class);
  }
  
  public function delete($userId, $cseEmailAddress, $optParams = [])
  {
    $params = ['userId' => $userId, 'cseEmailAddress' => $cseEmailAddress];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function get($userId, $cseEmailAddress, $optParams = [])
  {
    $params = ['userId' => $userId, 'cseEmailAddress' => $cseEmailAddress];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], CseIdentity::class);
  }
  
  public function listUsersSettingsCseIdentities($userId, $optParams = [])
  {
    $params = ['userId' => $userId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListCseIdentitiesResponse::class);
  }
  
  public function patch($userId, $emailAddress, CseIdentity $postBody, $optParams = [])
  {
    $params = ['userId' => $userId, 'emailAddress' => $emailAddress, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], CseIdentity::class);
  }
}


class_alias(UsersSettingsCseIdentities::class, 'Google_Service_Gmail_Resource_UsersSettingsCseIdentities');
