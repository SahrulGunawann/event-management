<?php


namespace Google\Service\Config\Resource;

use Google\Service\Config\ListResourceDriftsResponse;
use Google\Service\Config\ResourceDrift;


class ProjectsLocationsPreviewsResourceDrifts extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], ResourceDrift::class);
  }
  
  public function listProjectsLocationsPreviewsResourceDrifts($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListResourceDriftsResponse::class);
  }
}


class_alias(ProjectsLocationsPreviewsResourceDrifts::class, 'Google_Service_Config_Resource_ProjectsLocationsPreviewsResourceDrifts');
