<?php


namespace Google\Service\ShoppingContent\Resource;

use Google\Service\ShoppingContent\ReturnAddress as ReturnAddressModel;
use Google\Service\ShoppingContent\ReturnaddressCustomBatchRequest;
use Google\Service\ShoppingContent\ReturnaddressCustomBatchResponse;
use Google\Service\ShoppingContent\ReturnaddressListResponse;


class Returnaddress extends \Google\Service\Resource
{
  
  public function custombatch(ReturnaddressCustomBatchRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('custombatch', [$params], ReturnaddressCustomBatchResponse::class);
  }
  
  public function delete($merchantId, $returnAddressId, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'returnAddressId' => $returnAddressId];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function get($merchantId, $returnAddressId, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'returnAddressId' => $returnAddressId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], ReturnAddressModel::class);
  }
  
  public function insert($merchantId, ReturnAddressModel $postBody, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], ReturnAddressModel::class);
  }
  
  public function listReturnaddress($merchantId, $optParams = [])
  {
    $params = ['merchantId' => $merchantId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ReturnaddressListResponse::class);
  }
}


class_alias(Returnaddress::class, 'Google_Service_ShoppingContent_Resource_Returnaddress');
