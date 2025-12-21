<?php


namespace Google\Service\Analytics\Resource;

use Google\Service\Analytics\AccountSummaries;


class ManagementAccountSummaries extends \Google\Service\Resource
{
  
  public function listManagementAccountSummaries($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], AccountSummaries::class);
  }
}


class_alias(ManagementAccountSummaries::class, 'Google_Service_Analytics_Resource_ManagementAccountSummaries');
