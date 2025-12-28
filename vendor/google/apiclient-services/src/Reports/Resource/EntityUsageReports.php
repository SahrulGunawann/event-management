<?php


namespace Google\Service\Reports\Resource;

use Google\Service\Reports\UsageReports;


class EntityUsageReports extends \Google\Service\Resource
{
  
  public function get($entityType, $entityKey, $date, $optParams = [])
  {
    $params = ['entityType' => $entityType, 'entityKey' => $entityKey, 'date' => $date];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], UsageReports::class);
  }
}


class_alias(EntityUsageReports::class, 'Google_Service_Reports_Resource_EntityUsageReports');
