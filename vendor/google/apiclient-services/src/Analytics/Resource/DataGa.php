<?php


namespace Google\Service\Analytics\Resource;

use Google\Service\Analytics\GaData;


class DataGa extends \Google\Service\Resource
{
  
  public function get($ids, $startDate, $endDate, $metrics, $optParams = [])
  {
    $params = ['ids' => $ids, 'start-date' => $startDate, 'end-date' => $endDate, 'metrics' => $metrics];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GaData::class);
  }
}


class_alias(DataGa::class, 'Google_Service_Analytics_Resource_DataGa');
