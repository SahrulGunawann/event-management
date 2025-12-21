<?php


namespace Google\Service\AdSenseHost\Resource;

use Google\Service\AdSenseHost\Report;


class AccountsReports extends \Google\Service\Resource
{
  
  public function generate($accountId, $startDate, $endDate, $optParams = [])
  {
    $params = ['accountId' => $accountId, 'startDate' => $startDate, 'endDate' => $endDate];
    $params = array_merge($params, $optParams);
    return $this->call('generate', [$params], Report::class);
  }
}


class_alias(AccountsReports::class, 'Google_Service_AdSenseHost_Resource_AccountsReports');
