<?php


namespace Google\Service\AndroidPublisher\Resource;

use Google\Service\AndroidPublisher\BatchGetOrdersResponse;
use Google\Service\AndroidPublisher\Order;


class Orders extends \Google\Service\Resource
{
  
  public function batchget($packageName, $optParams = [])
  {
    $params = ['packageName' => $packageName];
    $params = array_merge($params, $optParams);
    return $this->call('batchget', [$params], BatchGetOrdersResponse::class);
  }
  
  public function get($packageName, $orderId, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'orderId' => $orderId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Order::class);
  }
  
  public function refund($packageName, $orderId, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'orderId' => $orderId];
    $params = array_merge($params, $optParams);
    return $this->call('refund', [$params]);
  }
}


class_alias(Orders::class, 'Google_Service_AndroidPublisher_Resource_Orders');
