<?php


namespace Google\Service\WorkloadManager\Resource;

use Google\Service\WorkloadManager\ListScannedResourcesResponse;


class ProjectsLocationsEvaluationsExecutionsScannedResources extends \Google\Service\Resource
{
  
  public function listProjectsLocationsEvaluationsExecutionsScannedResources($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListScannedResourcesResponse::class);
  }
}


class_alias(ProjectsLocationsEvaluationsExecutionsScannedResources::class, 'Google_Service_WorkloadManager_Resource_ProjectsLocationsEvaluationsExecutionsScannedResources');
