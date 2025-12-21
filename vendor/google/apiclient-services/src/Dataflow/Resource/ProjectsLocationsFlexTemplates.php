<?php


namespace Google\Service\Dataflow\Resource;

use Google\Service\Dataflow\LaunchFlexTemplateRequest;
use Google\Service\Dataflow\LaunchFlexTemplateResponse;


class ProjectsLocationsFlexTemplates extends \Google\Service\Resource
{
  
  public function launch($projectId, $location, LaunchFlexTemplateRequest $postBody, $optParams = [])
  {
    $params = ['projectId' => $projectId, 'location' => $location, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('launch', [$params], LaunchFlexTemplateResponse::class);
  }
}


class_alias(ProjectsLocationsFlexTemplates::class, 'Google_Service_Dataflow_Resource_ProjectsLocationsFlexTemplates');
