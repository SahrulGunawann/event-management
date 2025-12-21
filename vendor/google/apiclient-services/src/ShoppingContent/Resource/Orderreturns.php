<?php


namespace Google\Service\ShoppingContent\Resource;

use Google\Service\ShoppingContent\MerchantOrderReturn;
use Google\Service\ShoppingContent\OrderreturnsAcknowledgeRequest;
use Google\Service\ShoppingContent\OrderreturnsAcknowledgeResponse;
use Google\Service\ShoppingContent\OrderreturnsCreateOrderReturnRequest;
use Google\Service\ShoppingContent\OrderreturnsCreateOrderReturnResponse;
use Google\Service\ShoppingContent\OrderreturnsListResponse;
use Google\Service\ShoppingContent\OrderreturnsProcessRequest;
use Google\Service\ShoppingContent\OrderreturnsProcessResponse;


class Orderreturns extends \Google\Service\Resource
{
  
  public function acknowledge($merchantId, $returnId, OrderreturnsAcknowledgeRequest $postBody, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'returnId' => $returnId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('acknowledge', [$params], OrderreturnsAcknowledgeResponse::class);
  }
  
  public function createorderreturn($merchantId, OrderreturnsCreateOrderReturnRequest $postBody, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('createorderreturn', [$params], OrderreturnsCreateOrderReturnResponse::class);
  }
  
  public function get($merchantId, $returnId, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'returnId' => $returnId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], MerchantOrderReturn::class);
  }
  
  public function listOrderreturns($merchantId, $optParams = [])
  {
    $params = ['merchantId' => $merchantId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], OrderreturnsListResponse::class);
  }
  
  public function process($merchantId, $returnId, OrderreturnsProcessRequest $postBody, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'returnId' => $returnId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('process', [$params], OrderreturnsProcessResponse::class);
  }
}


class_alias(Orderreturns::class, 'Google_Service_ShoppingContent_Resource_Orderreturns');
