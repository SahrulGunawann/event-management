<?php


namespace Google\Service\Dfareporting\Resource;

use Google\Service\Dfareporting\Order;
use Google\Service\Dfareporting\OrdersListResponse;


class Orders extends \Google\Service\Resource
{
  
  public function get($profileId, $projectId, $id, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'projectId' => $projectId, 'id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Order::class);
  }
  
  public function listOrders($profileId, $projectId, $optParams = [])
  {
    $params = ['profileId' => $profileId, 'projectId' => $projectId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], OrdersListResponse::class);
  }
}


class_alias(Orders::class, 'Google_Service_Dfareporting_Resource_Orders');
