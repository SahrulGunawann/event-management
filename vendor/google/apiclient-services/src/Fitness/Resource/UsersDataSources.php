<?php


namespace Google\Service\Fitness\Resource;

use Google\Service\Fitness\DataSource;
use Google\Service\Fitness\ListDataSourcesResponse;


class UsersDataSources extends \Google\Service\Resource
{
  
  public function create($userId, DataSource $postBody, $optParams = [])
  {
    $params = ['userId' => $userId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], DataSource::class);
  }
  
  public function delete($userId, $dataSourceId, $optParams = [])
  {
    $params = ['userId' => $userId, 'dataSourceId' => $dataSourceId];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], DataSource::class);
  }
  
  public function get($userId, $dataSourceId, $optParams = [])
  {
    $params = ['userId' => $userId, 'dataSourceId' => $dataSourceId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], DataSource::class);
  }
  
  public function listUsersDataSources($userId, $optParams = [])
  {
    $params = ['userId' => $userId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListDataSourcesResponse::class);
  }
  
  public function update($userId, $dataSourceId, DataSource $postBody, $optParams = [])
  {
    $params = ['userId' => $userId, 'dataSourceId' => $dataSourceId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], DataSource::class);
  }
}


class_alias(UsersDataSources::class, 'Google_Service_Fitness_Resource_UsersDataSources');
