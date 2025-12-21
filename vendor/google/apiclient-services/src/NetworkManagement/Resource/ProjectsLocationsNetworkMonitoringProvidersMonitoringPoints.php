<?php


namespace Google\Service\NetworkManagement\Resource;

use Google\Service\NetworkManagement\ListMonitoringPointsResponse;
use Google\Service\NetworkManagement\MonitoringPoint;


class ProjectsLocationsNetworkMonitoringProvidersMonitoringPoints extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], MonitoringPoint::class);
  }
  
  public function listProjectsLocationsNetworkMonitoringProvidersMonitoringPoints($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListMonitoringPointsResponse::class);
  }
}


class_alias(ProjectsLocationsNetworkMonitoringProvidersMonitoringPoints::class, 'Google_Service_NetworkManagement_Resource_ProjectsLocationsNetworkMonitoringProvidersMonitoringPoints');
