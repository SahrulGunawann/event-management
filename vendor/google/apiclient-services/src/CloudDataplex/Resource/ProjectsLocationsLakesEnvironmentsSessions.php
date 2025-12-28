<?php


namespace Google\Service\CloudDataplex\Resource;

use Google\Service\CloudDataplex\GoogleCloudDataplexV1ListSessionsResponse;


class ProjectsLocationsLakesEnvironmentsSessions extends \Google\Service\Resource
{
  
  public function listProjectsLocationsLakesEnvironmentsSessions($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudDataplexV1ListSessionsResponse::class);
  }
}


class_alias(ProjectsLocationsLakesEnvironmentsSessions::class, 'Google_Service_CloudDataplex_Resource_ProjectsLocationsLakesEnvironmentsSessions');
