<?php


namespace Google\Service\Monitoring\Resource;

use Google\Service\Monitoring\CreateCollectdTimeSeriesRequest;
use Google\Service\Monitoring\CreateCollectdTimeSeriesResponse;


class ProjectsCollectdTimeSeries extends \Google\Service\Resource
{
  
  public function create($name, CreateCollectdTimeSeriesRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], CreateCollectdTimeSeriesResponse::class);
  }
}


class_alias(ProjectsCollectdTimeSeries::class, 'Google_Service_Monitoring_Resource_ProjectsCollectdTimeSeries');
