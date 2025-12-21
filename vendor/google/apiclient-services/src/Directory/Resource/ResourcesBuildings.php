<?php


namespace Google\Service\Directory\Resource;

use Google\Service\Directory\Building;
use Google\Service\Directory\Buildings;


class ResourcesBuildings extends \Google\Service\Resource
{
  
  public function delete($customer, $buildingId, $optParams = [])
  {
    $params = ['customer' => $customer, 'buildingId' => $buildingId];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function get($customer, $buildingId, $optParams = [])
  {
    $params = ['customer' => $customer, 'buildingId' => $buildingId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Building::class);
  }
  
  public function insert($customer, Building $postBody, $optParams = [])
  {
    $params = ['customer' => $customer, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Building::class);
  }
  
  public function listResourcesBuildings($customer, $optParams = [])
  {
    $params = ['customer' => $customer];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], Buildings::class);
  }
  
  public function patch($customer, $buildingId, Building $postBody, $optParams = [])
  {
    $params = ['customer' => $customer, 'buildingId' => $buildingId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Building::class);
  }
  
  public function update($customer, $buildingId, Building $postBody, $optParams = [])
  {
    $params = ['customer' => $customer, 'buildingId' => $buildingId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], Building::class);
  }
}


class_alias(ResourcesBuildings::class, 'Google_Service_Directory_Resource_ResourcesBuildings');
