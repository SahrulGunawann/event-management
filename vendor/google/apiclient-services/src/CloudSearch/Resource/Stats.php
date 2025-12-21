<?php


namespace Google\Service\CloudSearch\Resource;

use Google\Service\CloudSearch\GetCustomerIndexStatsResponse;
use Google\Service\CloudSearch\GetCustomerQueryStatsResponse;
use Google\Service\CloudSearch\GetCustomerSearchApplicationStatsResponse;
use Google\Service\CloudSearch\GetCustomerSessionStatsResponse;
use Google\Service\CloudSearch\GetCustomerUserStatsResponse;


class Stats extends \Google\Service\Resource
{
  
  public function getIndex($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('getIndex', [$params], GetCustomerIndexStatsResponse::class);
  }
  
  public function getQuery($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('getQuery', [$params], GetCustomerQueryStatsResponse::class);
  }
  
  public function getSearchapplication($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('getSearchapplication', [$params], GetCustomerSearchApplicationStatsResponse::class);
  }
  
  public function getSession($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('getSession', [$params], GetCustomerSessionStatsResponse::class);
  }
  
  public function getUser($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('getUser', [$params], GetCustomerUserStatsResponse::class);
  }
}


class_alias(Stats::class, 'Google_Service_CloudSearch_Resource_Stats');
