<?php


namespace Google\Service\DisplayVideo\Resource;

use Google\Service\DisplayVideo\EditGuaranteedOrderReadAccessorsRequest;
use Google\Service\DisplayVideo\EditGuaranteedOrderReadAccessorsResponse;
use Google\Service\DisplayVideo\GuaranteedOrder;
use Google\Service\DisplayVideo\ListGuaranteedOrdersResponse;


class GuaranteedOrders extends \Google\Service\Resource
{
  
  public function create(GuaranteedOrder $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], GuaranteedOrder::class);
  }
  
  public function editGuaranteedOrderReadAccessors($guaranteedOrderId, EditGuaranteedOrderReadAccessorsRequest $postBody, $optParams = [])
  {
    $params = ['guaranteedOrderId' => $guaranteedOrderId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('editGuaranteedOrderReadAccessors', [$params], EditGuaranteedOrderReadAccessorsResponse::class);
  }
  
  public function get($guaranteedOrderId, $optParams = [])
  {
    $params = ['guaranteedOrderId' => $guaranteedOrderId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GuaranteedOrder::class);
  }
  
  public function listGuaranteedOrders($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListGuaranteedOrdersResponse::class);
  }
  
  public function patch($guaranteedOrderId, GuaranteedOrder $postBody, $optParams = [])
  {
    $params = ['guaranteedOrderId' => $guaranteedOrderId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], GuaranteedOrder::class);
  }
}


class_alias(GuaranteedOrders::class, 'Google_Service_DisplayVideo_Resource_GuaranteedOrders');
