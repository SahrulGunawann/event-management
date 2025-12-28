<?php


namespace Google\Service\ShoppingContent\Resource;

use Google\Service\ShoppingContent\OrderTrackingSignal;


class Ordertrackingsignals extends \Google\Service\Resource
{
  
  public function create($merchantId, OrderTrackingSignal $postBody, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], OrderTrackingSignal::class);
  }
}


class_alias(Ordertrackingsignals::class, 'Google_Service_ShoppingContent_Resource_Ordertrackingsignals');
