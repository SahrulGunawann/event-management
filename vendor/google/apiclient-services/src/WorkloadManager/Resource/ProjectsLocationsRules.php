<?php


namespace Google\Service\WorkloadManager\Resource;

use Google\Service\WorkloadManager\ListRulesResponse;


class ProjectsLocationsRules extends \Google\Service\Resource
{
  
  public function listProjectsLocationsRules($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListRulesResponse::class);
  }
}


class_alias(ProjectsLocationsRules::class, 'Google_Service_WorkloadManager_Resource_ProjectsLocationsRules');
