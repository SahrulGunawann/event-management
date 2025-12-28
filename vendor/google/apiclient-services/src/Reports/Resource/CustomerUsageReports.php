<?php


namespace Google\Service\Reports\Resource;

use Google\Service\Reports\UsageReports;


class CustomerUsageReports extends \Google\Service\Resource
{
  
  public function get($date, $optParams = [])
  {
    $params = ['date' => $date];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], UsageReports::class);
  }
}


class_alias(CustomerUsageReports::class, 'Google_Service_Reports_Resource_CustomerUsageReports');
