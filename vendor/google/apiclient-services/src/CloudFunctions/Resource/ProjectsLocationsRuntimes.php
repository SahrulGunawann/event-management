<?php


namespace Google\Service\CloudFunctions\Resource;

use Google\Service\CloudFunctions\ListRuntimesResponse;


class ProjectsLocationsRuntimes extends \Google\Service\Resource
{
  
  public function listProjectsLocationsRuntimes($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListRuntimesResponse::class);
  }
}


class_alias(ProjectsLocationsRuntimes::class, 'Google_Service_CloudFunctions_Resource_ProjectsLocationsRuntimes');
