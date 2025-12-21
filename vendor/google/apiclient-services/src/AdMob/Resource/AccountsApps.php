<?php


namespace Google\Service\AdMob\Resource;

use Google\Service\AdMob\ListAppsResponse;


class AccountsApps extends \Google\Service\Resource
{
  
  public function listAccountsApps($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListAppsResponse::class);
  }
}


class_alias(AccountsApps::class, 'Google_Service_AdMob_Resource_AccountsApps');
