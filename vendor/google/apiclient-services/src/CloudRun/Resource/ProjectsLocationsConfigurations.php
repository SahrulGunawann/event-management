<?php


namespace Google\Service\CloudRun\Resource;

use Google\Service\CloudRun\Configuration;
use Google\Service\CloudRun\ListConfigurationsResponse;


class ProjectsLocationsConfigurations extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Configuration::class);
  }
  
  public function listProjectsLocationsConfigurations($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListConfigurationsResponse::class);
  }
}


class_alias(ProjectsLocationsConfigurations::class, 'Google_Service_CloudRun_Resource_ProjectsLocationsConfigurations');
