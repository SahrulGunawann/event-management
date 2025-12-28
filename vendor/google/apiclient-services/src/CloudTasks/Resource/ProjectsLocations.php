<?php


namespace Google\Service\CloudTasks\Resource;

use Google\Service\CloudTasks\CmekConfig;
use Google\Service\CloudTasks\ListLocationsResponse;
use Google\Service\CloudTasks\Location;


class ProjectsLocations extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Location::class);
  }
  
  public function getCmekConfig($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('getCmekConfig', [$params], CmekConfig::class);
  }
  
  public function listProjectsLocations($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListLocationsResponse::class);
  }
  
  public function updateCmekConfig($name, CmekConfig $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('updateCmekConfig', [$params], CmekConfig::class);
  }
}


class_alias(ProjectsLocations::class, 'Google_Service_CloudTasks_Resource_ProjectsLocations');
