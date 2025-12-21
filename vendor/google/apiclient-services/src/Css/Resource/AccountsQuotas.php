<?php


namespace Google\Service\Css\Resource;

use Google\Service\Css\ListQuotaGroupsResponse;


class AccountsQuotas extends \Google\Service\Resource
{
  
  public function listAccountsQuotas($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListQuotaGroupsResponse::class);
  }
}


class_alias(AccountsQuotas::class, 'Google_Service_Css_Resource_AccountsQuotas');
