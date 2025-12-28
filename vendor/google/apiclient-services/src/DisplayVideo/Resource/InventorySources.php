<?php


namespace Google\Service\DisplayVideo\Resource;

use Google\Service\DisplayVideo\EditInventorySourceReadWriteAccessorsRequest;
use Google\Service\DisplayVideo\InventorySource;
use Google\Service\DisplayVideo\InventorySourceAccessors;
use Google\Service\DisplayVideo\ListInventorySourcesResponse;


class InventorySources extends \Google\Service\Resource
{
  
  public function create(InventorySource $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], InventorySource::class);
  }
  
  public function editInventorySourceReadWriteAccessors($inventorySourceId, EditInventorySourceReadWriteAccessorsRequest $postBody, $optParams = [])
  {
    $params = ['inventorySourceId' => $inventorySourceId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('editInventorySourceReadWriteAccessors', [$params], InventorySourceAccessors::class);
  }
  
  public function get($inventorySourceId, $optParams = [])
  {
    $params = ['inventorySourceId' => $inventorySourceId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], InventorySource::class);
  }
  
  public function listInventorySources($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListInventorySourcesResponse::class);
  }
  
  public function patch($inventorySourceId, InventorySource $postBody, $optParams = [])
  {
    $params = ['inventorySourceId' => $inventorySourceId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], InventorySource::class);
  }
}


class_alias(InventorySources::class, 'Google_Service_DisplayVideo_Resource_InventorySources');
