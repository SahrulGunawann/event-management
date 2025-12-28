<?php


namespace Google\Service\Adsense\Resource;

use Google\Service\Adsense\ListPaymentsResponse;


class AccountsPayments extends \Google\Service\Resource
{
  
  public function listAccountsPayments($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListPaymentsResponse::class);
  }
}


class_alias(AccountsPayments::class, 'Google_Service_Adsense_Resource_AccountsPayments');
