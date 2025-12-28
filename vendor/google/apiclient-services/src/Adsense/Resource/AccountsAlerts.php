<?php


namespace Google\Service\Adsense\Resource;

use Google\Service\Adsense\ListAlertsResponse;


class AccountsAlerts extends \Google\Service\Resource
{
  
  public function listAccountsAlerts($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListAlertsResponse::class);
  }
}


class_alias(AccountsAlerts::class, 'Google_Service_Adsense_Resource_AccountsAlerts');
