<?php


namespace Google\Service\ShoppingContent\Resource;

use Google\Service\ShoppingContent\AccountStatus;
use Google\Service\ShoppingContent\AccountstatusesCustomBatchRequest;
use Google\Service\ShoppingContent\AccountstatusesCustomBatchResponse;
use Google\Service\ShoppingContent\AccountstatusesListResponse;


class Accountstatuses extends \Google\Service\Resource
{
  
  public function custombatch(AccountstatusesCustomBatchRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('custombatch', [$params], AccountstatusesCustomBatchResponse::class);
  }
  
  public function get($merchantId, $accountId, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'accountId' => $accountId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], AccountStatus::class);
  }
  
  public function listAccountstatuses($merchantId, $optParams = [])
  {
    $params = ['merchantId' => $merchantId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], AccountstatusesListResponse::class);
  }
}


class_alias(Accountstatuses::class, 'Google_Service_ShoppingContent_Resource_Accountstatuses');
