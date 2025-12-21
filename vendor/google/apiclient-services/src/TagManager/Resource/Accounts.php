<?php


namespace Google\Service\TagManager\Resource;

use Google\Service\TagManager\Account;
use Google\Service\TagManager\ListAccountsResponse;


class Accounts extends \Google\Service\Resource
{
  
  public function get($path, $optParams = [])
  {
    $params = ['path' => $path];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Account::class);
  }
  
  public function listAccounts($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListAccountsResponse::class);
  }
  
  public function update($path, Account $postBody, $optParams = [])
  {
    $params = ['path' => $path, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], Account::class);
  }
}


class_alias(Accounts::class, 'Google_Service_TagManager_Resource_Accounts');
