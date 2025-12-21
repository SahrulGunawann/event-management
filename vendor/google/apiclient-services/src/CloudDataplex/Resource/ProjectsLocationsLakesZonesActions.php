<?php


namespace Google\Service\CloudDataplex\Resource;

use Google\Service\CloudDataplex\GoogleCloudDataplexV1ListActionsResponse;


class ProjectsLocationsLakesZonesActions extends \Google\Service\Resource
{
  
  public function listProjectsLocationsLakesZonesActions($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudDataplexV1ListActionsResponse::class);
  }
}


class_alias(ProjectsLocationsLakesZonesActions::class, 'Google_Service_CloudDataplex_Resource_ProjectsLocationsLakesZonesActions');
