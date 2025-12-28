<?php


namespace Google\Service\ShoppingContent\Resource;

use Google\Service\ShoppingContent\ReturnPolicy as ReturnPolicyModel;
use Google\Service\ShoppingContent\ReturnpolicyCustomBatchRequest;
use Google\Service\ShoppingContent\ReturnpolicyCustomBatchResponse;
use Google\Service\ShoppingContent\ReturnpolicyListResponse;


class Returnpolicy extends \Google\Service\Resource
{
  
  public function custombatch(ReturnpolicyCustomBatchRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('custombatch', [$params], ReturnpolicyCustomBatchResponse::class);
  }
  
  public function delete($merchantId, $returnPolicyId, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'returnPolicyId' => $returnPolicyId];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function get($merchantId, $returnPolicyId, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'returnPolicyId' => $returnPolicyId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], ReturnPolicyModel::class);
  }
  
  public function insert($merchantId, ReturnPolicyModel $postBody, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], ReturnPolicyModel::class);
  }
  
  public function listReturnpolicy($merchantId, $optParams = [])
  {
    $params = ['merchantId' => $merchantId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ReturnpolicyListResponse::class);
  }
}


class_alias(Returnpolicy::class, 'Google_Service_ShoppingContent_Resource_Returnpolicy');
