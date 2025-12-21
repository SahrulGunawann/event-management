<?php


namespace Google\Service\PostmasterTools\Resource;

use Google\Service\PostmasterTools\ListTrafficStatsResponse;
use Google\Service\PostmasterTools\TrafficStats;


class DomainsTrafficStats extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], TrafficStats::class);
  }
  
  public function listDomainsTrafficStats($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListTrafficStatsResponse::class);
  }
}


class_alias(DomainsTrafficStats::class, 'Google_Service_PostmasterTools_Resource_DomainsTrafficStats');
