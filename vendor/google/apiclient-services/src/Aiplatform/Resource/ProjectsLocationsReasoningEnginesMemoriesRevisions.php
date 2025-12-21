<?php


namespace Google\Service\Aiplatform\Resource;

use Google\Service\Aiplatform\GoogleCloudAiplatformV1ListMemoryRevisionsResponse;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1MemoryRevision;


class ProjectsLocationsReasoningEnginesMemoriesRevisions extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleCloudAiplatformV1MemoryRevision::class);
  }
  
  public function listProjectsLocationsReasoningEnginesMemoriesRevisions($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudAiplatformV1ListMemoryRevisionsResponse::class);
  }
}


class_alias(ProjectsLocationsReasoningEnginesMemoriesRevisions::class, 'Google_Service_Aiplatform_Resource_ProjectsLocationsReasoningEnginesMemoriesRevisions');
