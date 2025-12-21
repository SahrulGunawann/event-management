<?php


namespace Google\Service\Monitoring\Resource;

use Google\Service\Monitoring\CreateTimeSeriesRequest;
use Google\Service\Monitoring\ListTimeSeriesResponse;
use Google\Service\Monitoring\MonitoringEmpty;
use Google\Service\Monitoring\QueryTimeSeriesRequest;
use Google\Service\Monitoring\QueryTimeSeriesResponse;


class ProjectsTimeSeries extends \Google\Service\Resource
{
  
  public function create($name, CreateTimeSeriesRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], MonitoringEmpty::class);
  }
  
  public function createService($name, CreateTimeSeriesRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('createService', [$params], MonitoringEmpty::class);
  }
  
  public function listProjectsTimeSeries($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListTimeSeriesResponse::class);
  }
  
  public function query($name, QueryTimeSeriesRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('query', [$params], QueryTimeSeriesResponse::class);
  }
}


class_alias(ProjectsTimeSeries::class, 'Google_Service_Monitoring_Resource_ProjectsTimeSeries');
