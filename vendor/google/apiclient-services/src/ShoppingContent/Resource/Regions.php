<?php


namespace Google\Service\ShoppingContent\Resource;

use Google\Service\ShoppingContent\ListRegionsResponse;
use Google\Service\ShoppingContent\Region;


class Regions extends \Google\Service\Resource
{
  
  public function create($merchantId, Region $postBody, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], Region::class);
  }
  
  public function delete($merchantId, $regionId, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'regionId' => $regionId];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function get($merchantId, $regionId, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'regionId' => $regionId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Region::class);
  }
  
  public function listRegions($merchantId, $optParams = [])
  {
    $params = ['merchantId' => $merchantId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListRegionsResponse::class);
  }
  
  public function patch($merchantId, $regionId, Region $postBody, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'regionId' => $regionId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Region::class);
  }
}


class_alias(Regions::class, 'Google_Service_ShoppingContent_Resource_Regions');
