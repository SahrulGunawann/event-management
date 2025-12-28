<?php


namespace Google\Service\Adsense\Resource;

use Google\Service\Adsense\Account;
use Google\Service\Adsense\AdBlockingRecoveryTag;
use Google\Service\Adsense\ListAccountsResponse;
use Google\Service\Adsense\ListChildAccountsResponse;


class Accounts extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Account::class);
  }
  
  public function getAdBlockingRecoveryTag($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('getAdBlockingRecoveryTag', [$params], AdBlockingRecoveryTag::class);
  }
  
  public function listAccounts($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListAccountsResponse::class);
  }
  
  public function listChildAccounts($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('listChildAccounts', [$params], ListChildAccountsResponse::class);
  }
}


class_alias(Accounts::class, 'Google_Service_Adsense_Resource_Accounts');
