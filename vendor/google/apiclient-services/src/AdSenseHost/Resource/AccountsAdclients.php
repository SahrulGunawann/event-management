<?php


namespace Google\Service\AdSenseHost\Resource;

use Google\Service\AdSenseHost\AdClient;
use Google\Service\AdSenseHost\AdClients;


class AccountsAdclients extends \Google\Service\Resource
{
  
  public function get($accountId, $adClientId, $optParams = [])
  {
    $params = ['accountId' => $accountId, 'adClientId' => $adClientId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], AdClient::class);
  }
  
  public function listAccountsAdclients($accountId, $optParams = [])
  {
    $params = ['accountId' => $accountId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], AdClients::class);
  }
}


class_alias(AccountsAdclients::class, 'Google_Service_AdSenseHost_Resource_AccountsAdclients');
