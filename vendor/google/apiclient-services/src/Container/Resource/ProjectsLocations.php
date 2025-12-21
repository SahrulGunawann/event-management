<?php


namespace Google\Service\Container\Resource;

use Google\Service\Container\ServerConfig;


class ProjectsLocations extends \Google\Service\Resource
{
  
  public function getServerConfig($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('getServerConfig', [$params], ServerConfig::class);
  }
}


class_alias(ProjectsLocations::class, 'Google_Service_Container_Resource_ProjectsLocations');
