<?php


namespace Google\Service\Adsense\Resource;

use Google\Service\Adsense\AdClient;
use Google\Service\Adsense\AdClientAdCode;
use Google\Service\Adsense\ListAdClientsResponse;


class AccountsAdclients extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], AdClient::class);
  }
  
  public function getAdcode($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('getAdcode', [$params], AdClientAdCode::class);
  }
  
  public function listAccountsAdclients($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListAdClientsResponse::class);
  }
}


class_alias(AccountsAdclients::class, 'Google_Service_Adsense_Resource_AccountsAdclients');
