<?php


namespace Google\Service\Reports\Resource;

use Google\Service\Reports\UsageReports;


class UserUsageReport extends \Google\Service\Resource
{
  
  public function get($userKey, $date, $optParams = [])
  {
    $params = ['userKey' => $userKey, 'date' => $date];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], UsageReports::class);
  }
}


class_alias(UserUsageReport::class, 'Google_Service_Reports_Resource_UserUsageReport');
