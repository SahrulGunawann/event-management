<?php


namespace Google\Service\Aiplatform\Resource;

use Google\Service\Aiplatform\GoogleCloudAiplatformV1ListEventsResponse;


class ProjectsLocationsReasoningEnginesSessionsEvents extends \Google\Service\Resource
{
  
  public function listProjectsLocationsReasoningEnginesSessionsEvents($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudAiplatformV1ListEventsResponse::class);
  }
}


class_alias(ProjectsLocationsReasoningEnginesSessionsEvents::class, 'Google_Service_Aiplatform_Resource_ProjectsLocationsReasoningEnginesSessionsEvents');
