<?php


namespace Google\Service\Gmail\Resource;

use Google\Service\Gmail\Filter;
use Google\Service\Gmail\ListFiltersResponse;


class UsersSettingsFilters extends \Google\Service\Resource
{
  
  public function create($userId, Filter $postBody, $optParams = [])
  {
    $params = ['userId' => $userId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], Filter::class);
  }
  
  public function delete($userId, $id, $optParams = [])
  {
    $params = ['userId' => $userId, 'id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function get($userId, $id, $optParams = [])
  {
    $params = ['userId' => $userId, 'id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Filter::class);
  }
  
  public function listUsersSettingsFilters($userId, $optParams = [])
  {
    $params = ['userId' => $userId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListFiltersResponse::class);
  }
}


class_alias(UsersSettingsFilters::class, 'Google_Service_Gmail_Resource_UsersSettingsFilters');
