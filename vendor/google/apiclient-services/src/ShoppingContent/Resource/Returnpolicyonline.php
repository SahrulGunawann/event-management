<?php


namespace Google\Service\ShoppingContent\Resource;

use Google\Service\ShoppingContent\ListReturnPolicyOnlineResponse;
use Google\Service\ShoppingContent\ReturnPolicyOnline as ReturnPolicyOnlineModel;


class Returnpolicyonline extends \Google\Service\Resource
{
  
  public function create($merchantId, ReturnPolicyOnlineModel $postBody, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], ReturnPolicyOnlineModel::class);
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
    return $this->call('get', [$params], ReturnPolicyOnlineModel::class);
  }
  
  public function listReturnpolicyonline($merchantId, $optParams = [])
  {
    $params = ['merchantId' => $merchantId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListReturnPolicyOnlineResponse::class);
  }
  
  public function patch($merchantId, $returnPolicyId, ReturnPolicyOnlineModel $postBody, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'returnPolicyId' => $returnPolicyId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], ReturnPolicyOnlineModel::class);
  }
}


class_alias(Returnpolicyonline::class, 'Google_Service_ShoppingContent_Resource_Returnpolicyonline');
