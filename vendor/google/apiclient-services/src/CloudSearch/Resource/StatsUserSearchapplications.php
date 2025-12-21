<?php


namespace Google\Service\CloudSearch\Resource;

use Google\Service\CloudSearch\GetSearchApplicationUserStatsResponse;


class StatsUserSearchapplications extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GetSearchApplicationUserStatsResponse::class);
  }
}


class_alias(StatsUserSearchapplications::class, 'Google_Service_CloudSearch_Resource_StatsUserSearchapplications');
