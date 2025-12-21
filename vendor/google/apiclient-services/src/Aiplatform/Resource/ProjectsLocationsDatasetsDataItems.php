<?php


namespace Google\Service\Aiplatform\Resource;

use Google\Service\Aiplatform\GoogleCloudAiplatformV1ListDataItemsResponse;


class ProjectsLocationsDatasetsDataItems extends \Google\Service\Resource
{
  
  public function listProjectsLocationsDatasetsDataItems($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudAiplatformV1ListDataItemsResponse::class);
  }
}


class_alias(ProjectsLocationsDatasetsDataItems::class, 'Google_Service_Aiplatform_Resource_ProjectsLocationsDatasetsDataItems');
