<?php


namespace Google\Service\AdMob\Resource;

use Google\Service\AdMob\ListPublisherAccountsResponse;
use Google\Service\AdMob\PublisherAccount;


class Accounts extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], PublisherAccount::class);
  }
  
  public function listAccounts($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListPublisherAccountsResponse::class);
  }
}


class_alias(Accounts::class, 'Google_Service_AdMob_Resource_Accounts');
