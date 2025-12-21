<?php


namespace Google\Service\AdExchangeBuyer\Resource;

use Google\Service\AdExchangeBuyer\PerformanceReportList;


class PerformanceReport extends \Google\Service\Resource
{
  
  public function listPerformanceReport($accountId, $endDateTime, $startDateTime, $optParams = [])
  {
    $params = ['accountId' => $accountId, 'endDateTime' => $endDateTime, 'startDateTime' => $startDateTime];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], PerformanceReportList::class);
  }
}


class_alias(PerformanceReport::class, 'Google_Service_AdExchangeBuyer_Resource_PerformanceReport');
