<?php


namespace Google\Service\Analytics\Resource;

use Google\Service\Analytics\McfData;


class DataMcf extends \Google\Service\Resource
{
  
  public function get($ids, $startDate, $endDate, $metrics, $optParams = [])
  {
    $params = ['ids' => $ids, 'start-date' => $startDate, 'end-date' => $endDate, 'metrics' => $metrics];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], McfData::class);
  }
}


class_alias(DataMcf::class, 'Google_Service_Analytics_Resource_DataMcf');
