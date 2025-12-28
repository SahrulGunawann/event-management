<?php


namespace Google\Service\CloudSearch\Resource;

use Google\Service\CloudSearch\GetSearchApplicationSessionStatsResponse;


class StatsSessionSearchapplications extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GetSearchApplicationSessionStatsResponse::class);
  }
}


class_alias(StatsSessionSearchapplications::class, 'Google_Service_CloudSearch_Resource_StatsSessionSearchapplications');
