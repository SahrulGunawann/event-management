<?php


namespace Google\Service\ShoppingContent\Resource;

use Google\Service\ShoppingContent\AccountCredentials;


class AccountsCredentials extends \Google\Service\Resource
{
  
  public function create($accountId, AccountCredentials $postBody, $optParams = [])
  {
    $params = ['accountId' => $accountId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], AccountCredentials::class);
  }
}


class_alias(AccountsCredentials::class, 'Google_Service_ShoppingContent_Resource_AccountsCredentials');
