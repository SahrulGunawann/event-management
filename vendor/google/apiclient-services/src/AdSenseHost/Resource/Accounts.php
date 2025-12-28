<?php


namespace Google\Service\AdSenseHost\Resource;

use Google\Service\AdSenseHost\Account;
use Google\Service\AdSenseHost\Accounts as AccountsModel;


class Accounts extends \Google\Service\Resource
{
  
  public function get($accountId, $optParams = [])
  {
    $params = ['accountId' => $accountId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Account::class);
  }
  
  public function listAccounts($filterAdClientId, $optParams = [])
  {
    $params = ['filterAdClientId' => $filterAdClientId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], AccountsModel::class);
  }
}


class_alias(Accounts::class, 'Google_Service_AdSenseHost_Resource_Accounts');
