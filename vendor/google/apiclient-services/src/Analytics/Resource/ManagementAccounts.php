<?php


namespace Google\Service\Analytics\Resource;

use Google\Service\Analytics\Accounts;


class ManagementAccounts extends \Google\Service\Resource
{
  
  public function listManagementAccounts($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], Accounts::class);
  }
}


class_alias(ManagementAccounts::class, 'Google_Service_Analytics_Resource_ManagementAccounts');
