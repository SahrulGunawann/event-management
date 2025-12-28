<?php


namespace Google\Service\Monitoring\Resource;

use Google\Service\Monitoring\ListMonitoredResourceDescriptorsResponse;
use Google\Service\Monitoring\MonitoredResourceDescriptor;


class ProjectsMonitoredResourceDescriptors extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], MonitoredResourceDescriptor::class);
  }
  
  public function listProjectsMonitoredResourceDescriptors($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListMonitoredResourceDescriptorsResponse::class);
  }
}


class_alias(ProjectsMonitoredResourceDescriptors::class, 'Google_Service_Monitoring_Resource_ProjectsMonitoredResourceDescriptors');
