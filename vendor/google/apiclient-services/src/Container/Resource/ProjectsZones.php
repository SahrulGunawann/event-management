<?php


namespace Google\Service\Container\Resource;

use Google\Service\Container\ServerConfig;


class ProjectsZones extends \Google\Service\Resource
{
  
  public function getServerconfig($projectId, $zone, $optParams = [])
  {
    $params = ['projectId' => $projectId, 'zone' => $zone];
    $params = array_merge($params, $optParams);
    return $this->call('getServerconfig', [$params], ServerConfig::class);
  }
}


class_alias(ProjectsZones::class, 'Google_Service_Container_Resource_ProjectsZones');
