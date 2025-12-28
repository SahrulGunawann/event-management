<?php


namespace Google\Service\ChecksService\Resource;

use Google\Service\ChecksService\GoogleChecksAccountV1alphaApp;
use Google\Service\ChecksService\GoogleChecksAccountV1alphaListAppsResponse;


class AccountsApps extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleChecksAccountV1alphaApp::class);
  }
  
  public function listAccountsApps($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleChecksAccountV1alphaListAppsResponse::class);
  }
}


class_alias(AccountsApps::class, 'Google_Service_ChecksService_Resource_AccountsApps');
