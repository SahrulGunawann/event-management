<?php


namespace Google\Service\Games\Resource;

use Google\Service\Games\StatsResponse;


class Stats extends \Google\Service\Resource
{
  
  public function get($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], StatsResponse::class);
  }
}


class_alias(Stats::class, 'Google_Service_Games_Resource_Stats');
