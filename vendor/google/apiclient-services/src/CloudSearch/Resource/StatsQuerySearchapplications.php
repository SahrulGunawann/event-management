<?php


namespace Google\Service\CloudSearch\Resource;

use Google\Service\CloudSearch\GetSearchApplicationQueryStatsResponse;


class StatsQuerySearchapplications extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GetSearchApplicationQueryStatsResponse::class);
  }
}


class_alias(StatsQuerySearchapplications::class, 'Google_Service_CloudSearch_Resource_StatsQuerySearchapplications');
