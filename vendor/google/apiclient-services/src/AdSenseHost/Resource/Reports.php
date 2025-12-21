<?php


namespace Google\Service\AdSenseHost\Resource;

use Google\Service\AdSenseHost\Report;


class Reports extends \Google\Service\Resource
{
  
  public function generate($startDate, $endDate, $optParams = [])
  {
    $params = ['startDate' => $startDate, 'endDate' => $endDate];
    $params = array_merge($params, $optParams);
    return $this->call('generate', [$params], Report::class);
  }
}


class_alias(Reports::class, 'Google_Service_AdSenseHost_Resource_Reports');
