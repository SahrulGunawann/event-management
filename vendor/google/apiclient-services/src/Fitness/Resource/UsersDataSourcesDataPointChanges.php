<?php


namespace Google\Service\Fitness\Resource;

use Google\Service\Fitness\ListDataPointChangesResponse;


class UsersDataSourcesDataPointChanges extends \Google\Service\Resource
{
  
  public function listUsersDataSourcesDataPointChanges($userId, $dataSourceId, $optParams = [])
  {
    $params = ['userId' => $userId, 'dataSourceId' => $dataSourceId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListDataPointChangesResponse::class);
  }
}


class_alias(UsersDataSourcesDataPointChanges::class, 'Google_Service_Fitness_Resource_UsersDataSourcesDataPointChanges');
