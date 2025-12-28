<?php


namespace Google\Service\DataFusion\Resource;

use Google\Service\DataFusion\ListAvailableVersionsResponse;


class ProjectsLocationsVersions extends \Google\Service\Resource
{
  
  public function listProjectsLocationsVersions($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListAvailableVersionsResponse::class);
  }
}


class_alias(ProjectsLocationsVersions::class, 'Google_Service_DataFusion_Resource_ProjectsLocationsVersions');
