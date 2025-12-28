<?php


namespace Google\Service\CloudSearch\Resource;

use Google\Service\CloudSearch\GetDataSourceIndexStatsResponse;


class StatsIndexDatasources extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GetDataSourceIndexStatsResponse::class);
  }
}


class_alias(StatsIndexDatasources::class, 'Google_Service_CloudSearch_Resource_StatsIndexDatasources');
