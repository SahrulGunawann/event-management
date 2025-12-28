<?php


namespace Google\Service\Dfareporting\Resource;

use Google\Service\Dfareporting\InventoryItem;
use Google\Service\Dfareporting\InventoryItemsListResponse;


class InventoryItems extends \Google\Service\Resource
{
  
  public function get($profileId, $projectId, $id, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'projectId' => $projectId, 'id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], InventoryItem::class);
  }
  
  public function listInventoryItems($profileId, $projectId, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'projectId' => $projectId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], InventoryItemsListResponse::class);
  }
}


class_alias(InventoryItems::class, 'Google_Service_Dfareporting_Resource_InventoryItems');
