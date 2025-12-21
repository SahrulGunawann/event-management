<?php


namespace Google\Service\Config\Resource;

use Google\Service\Config\ListResourceChangesResponse;
use Google\Service\Config\ResourceChange;


class ProjectsLocationsPreviewsResourceChanges extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], ResourceChange::class);
  }
  
  public function listProjectsLocationsPreviewsResourceChanges($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListResourceChangesResponse::class);
  }
}


class_alias(ProjectsLocationsPreviewsResourceChanges::class, 'Google_Service_Config_Resource_ProjectsLocationsPreviewsResourceChanges');
