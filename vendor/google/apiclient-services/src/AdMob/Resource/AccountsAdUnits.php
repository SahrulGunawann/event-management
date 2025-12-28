<?php


namespace Google\Service\AdMob\Resource;

use Google\Service\AdMob\ListAdUnitsResponse;


class AccountsAdUnits extends \Google\Service\Resource
{
  
  public function listAccountsAdUnits($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListAdUnitsResponse::class);
  }
}


class_alias(AccountsAdUnits::class, 'Google_Service_AdMob_Resource_AccountsAdUnits');
