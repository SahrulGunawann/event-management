<?php


namespace Google\Service\Monitoring\Resource;

use Google\Service\Monitoring\ListTimeSeriesResponse;


class FoldersTimeSeries extends \Google\Service\Resource
{
  
  public function listFoldersTimeSeries($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListTimeSeriesResponse::class);
  }
}


class_alias(FoldersTimeSeries::class, 'Google_Service_Monitoring_Resource_FoldersTimeSeries');
