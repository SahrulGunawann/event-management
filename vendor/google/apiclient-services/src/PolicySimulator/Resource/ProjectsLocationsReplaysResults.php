<?php


namespace Google\Service\PolicySimulator\Resource;

use Google\Service\PolicySimulator\GoogleCloudPolicysimulatorV1ListReplayResultsResponse;


class ProjectsLocationsReplaysResults extends \Google\Service\Resource
{
  
  public function listProjectsLocationsReplaysResults($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudPolicysimulatorV1ListReplayResultsResponse::class);
  }
}


class_alias(ProjectsLocationsReplaysResults::class, 'Google_Service_PolicySimulator_Resource_ProjectsLocationsReplaysResults');
