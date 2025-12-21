<?php


namespace Google\Service\CloudComposer\Resource;

use Google\Service\CloudComposer\ListImageVersionsResponse;


class ProjectsLocationsImageVersions extends \Google\Service\Resource
{
  
  public function listProjectsLocationsImageVersions($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListImageVersionsResponse::class);
  }
}


class_alias(ProjectsLocationsImageVersions::class, 'Google_Service_CloudComposer_Resource_ProjectsLocationsImageVersions');
