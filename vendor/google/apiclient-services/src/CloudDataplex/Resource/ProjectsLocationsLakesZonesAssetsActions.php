<?php


namespace Google\Service\CloudDataplex\Resource;

use Google\Service\CloudDataplex\GoogleCloudDataplexV1ListActionsResponse;


class ProjectsLocationsLakesZonesAssetsActions extends \Google\Service\Resource
{
  
  public function listProjectsLocationsLakesZonesAssetsActions($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudDataplexV1ListActionsResponse::class);
  }
}


class_alias(ProjectsLocationsLakesZonesAssetsActions::class, 'Google_Service_CloudDataplex_Resource_ProjectsLocationsLakesZonesAssetsActions');
