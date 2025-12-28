<?php


namespace Google\Service\Fitness\Resource;

use Google\Service\Fitness\ListSessionsResponse;
use Google\Service\Fitness\Session;


class UsersSessions extends \Google\Service\Resource
{
  
  public function delete($userId, $sessionId, $optParams = [])
  {
    $params = ['userId' => $userId, 'sessionId' => $sessionId];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function listUsersSessions($userId, $optParams = [])
  {
    $params = ['userId' => $userId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListSessionsResponse::class);
  }
  
  public function update($userId, $sessionId, Session $postBody, $optParams = [])
  {
    $params = ['userId' => $userId, 'sessionId' => $sessionId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], Session::class);
  }
}


class_alias(UsersSessions::class, 'Google_Service_Fitness_Resource_UsersSessions');
