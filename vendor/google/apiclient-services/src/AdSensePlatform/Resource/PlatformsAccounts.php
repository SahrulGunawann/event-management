<?php


namespace Google\Service\AdSensePlatform\Resource;

use Google\Service\AdSensePlatform\Account;
use Google\Service\AdSensePlatform\CloseAccountRequest;
use Google\Service\AdSensePlatform\CloseAccountResponse;
use Google\Service\AdSensePlatform\ListAccountsResponse;
use Google\Service\AdSensePlatform\LookupAccountResponse;


class PlatformsAccounts extends \Google\Service\Resource
{
  
  public function close($name, CloseAccountRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('close', [$params], CloseAccountResponse::class);
  }
  
  public function create($parent, Account $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], Account::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Account::class);
  }
  
  public function listPlatformsAccounts($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListAccountsResponse::class);
  }
  
  public function lookup($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('lookup', [$params], LookupAccountResponse::class);
  }
}


class_alias(PlatformsAccounts::class, 'Google_Service_AdSensePlatform_Resource_PlatformsAccounts');
