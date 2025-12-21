<?php


namespace Google\Service\AppHub\Resource;

use Google\Service\AppHub\DiscoveredWorkload;
use Google\Service\AppHub\ListDiscoveredWorkloadsResponse;
use Google\Service\AppHub\LookupDiscoveredWorkloadResponse;


class ProjectsLocationsDiscoveredWorkloads extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], DiscoveredWorkload::class);
  }
  
  public function listProjectsLocationsDiscoveredWorkloads($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListDiscoveredWorkloadsResponse::class);
  }
  
  public function lookup($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('lookup', [$params], LookupDiscoveredWorkloadResponse::class);
  }
}


class_alias(ProjectsLocationsDiscoveredWorkloads::class, 'Google_Service_AppHub_Resource_ProjectsLocationsDiscoveredWorkloads');
