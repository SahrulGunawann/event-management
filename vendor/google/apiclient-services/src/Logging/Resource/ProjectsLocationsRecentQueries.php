<?php


namespace Google\Service\Logging\Resource;

use Google\Service\Logging\ListRecentQueriesResponse;


class ProjectsLocationsRecentQueries extends \Google\Service\Resource
{
  
  public function listProjectsLocationsRecentQueries($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListRecentQueriesResponse::class);
  }
}


class_alias(ProjectsLocationsRecentQueries::class, 'Google_Service_Logging_Resource_ProjectsLocationsRecentQueries');
