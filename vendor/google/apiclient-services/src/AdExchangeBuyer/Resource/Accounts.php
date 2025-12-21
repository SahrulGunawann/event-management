<?php


namespace Google\Service\AdExchangeBuyer\Resource;

use Google\Service\AdExchangeBuyer\Account;
use Google\Service\AdExchangeBuyer\AccountsList;


class Accounts extends \Google\Service\Resource
{
  
  public function get($id, $optParams = [])
  {
    $params = ['id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Account::class);
  }
  
  public function listAccounts($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], AccountsList::class);
  }
  
  public function patch($id, Account $postBody, $optParams = [])
  {
    $params = ['id' => $id, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Account::class);
  }
  
  public function update($id, Account $postBody, $optParams = [])
  {
    $params = ['id' => $id, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], Account::class);
  }
}


class_alias(Accounts::class, 'Google_Service_AdExchangeBuyer_Resource_Accounts');
