<?php


namespace Google\Service\PolicyAnalyzer\Resource;

use Google\Service\PolicyAnalyzer\GoogleCloudPolicyanalyzerV1QueryActivityResponse;


class ProjectsLocationsActivityTypesActivities extends \Google\Service\Resource
{
  
  public function query($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('query', [$params], GoogleCloudPolicyanalyzerV1QueryActivityResponse::class);
  }
}


class_alias(ProjectsLocationsActivityTypesActivities::class, 'Google_Service_PolicyAnalyzer_Resource_ProjectsLocationsActivityTypesActivities');
