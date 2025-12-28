<?php


namespace Google\Service\Gmail\Resource;

use Google\Service\Gmail\ListHistoryResponse;


class UsersHistory extends \Google\Service\Resource
{
  
  public function listUsersHistory($userId, $optParams = [])
  {
    $params = ['userId' => $userId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListHistoryResponse::class);
  }
}


class_alias(UsersHistory::class, 'Google_Service_Gmail_Resource_UsersHistory');
