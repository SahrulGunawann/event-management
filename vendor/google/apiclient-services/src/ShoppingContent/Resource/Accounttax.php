<?php


namespace Google\Service\ShoppingContent\Resource;

use Google\Service\ShoppingContent\AccountTax as AccountTaxModel;
use Google\Service\ShoppingContent\AccounttaxCustomBatchRequest;
use Google\Service\ShoppingContent\AccounttaxCustomBatchResponse;
use Google\Service\ShoppingContent\AccounttaxListResponse;


class Accounttax extends \Google\Service\Resource
{
  
  public function custombatch(AccounttaxCustomBatchRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('custombatch', [$params], AccounttaxCustomBatchResponse::class);
  }
  
  public function get($merchantId, $accountId, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'accountId' => $accountId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], AccountTaxModel::class);
  }
  
  public function listAccounttax($merchantId, $optParams = [])
  {
    $params = ['merchantId' => $merchantId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], AccounttaxListResponse::class);
  }
  
  public function update($merchantId, $accountId, AccountTaxModel $postBody, $optParams = [])
  {
    $params = ['merchantId' => $merchantId, 'accountId' => $accountId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], AccountTaxModel::class);
  }
}


class_alias(Accounttax::class, 'Google_Service_ShoppingContent_Resource_Accounttax');
