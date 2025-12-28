<?php


namespace Google\Service\Analytics\Resource;

use Google\Service\Analytics\RealtimeData;


class DataRealtime extends \Google\Service\Resource
{
  
  public function get($ids, $metrics, $optParams = [])
  {
    $params = ['ids' => $ids, 'metrics' => $metrics];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], RealtimeData::class);
  }
}


class_alias(DataRealtime::class, 'Google_Service_Analytics_Resource_DataRealtime');
