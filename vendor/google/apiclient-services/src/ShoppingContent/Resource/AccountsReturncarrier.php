<?php


namespace Google\Service\ShoppingContent\Resource;

use Google\Service\ShoppingContent\AccountReturnCarrier;
use Google\Service\ShoppingContent\ListAccountReturnCarrierResponse;


class AccountsReturncarrier extends \Google\Service\Resource
{
  
  public function create($accountId, AccountReturnCarrier $postBody, $optParams = [])
  {
    $params = ['accountId' => $accountId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], AccountReturnCarrier::class);
  }
  
  public function delete($accountId, $carrierAccountId, $optParams = [])
  {
    $params = ['accountId' => $accountId, 'carrierAccountId' => $carrierAccountId];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function listAccountsReturncarrier($accountId, $optParams = [])
  {
    $params = ['accountId' => $accountId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListAccountReturnCarrierResponse::class);
  }
  
  public function patch($accountId, $carrierAccountId, AccountReturnCarrier $postBody, $optParams = [])
  {
    $params = ['accountId' => $accountId, 'carrierAccountId' => $carrierAccountId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], AccountReturnCarrier::class);
  }
}


class_alias(AccountsReturncarrier::class, 'Google_Service_ShoppingContent_Resource_AccountsReturncarrier');
