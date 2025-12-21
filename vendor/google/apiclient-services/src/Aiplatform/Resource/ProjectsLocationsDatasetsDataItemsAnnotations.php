<?php


namespace Google\Service\Aiplatform\Resource;

use Google\Service\Aiplatform\GoogleCloudAiplatformV1ListAnnotationsResponse;


class ProjectsLocationsDatasetsDataItemsAnnotations extends \Google\Service\Resource
{
  
  public function listProjectsLocationsDatasetsDataItemsAnnotations($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudAiplatformV1ListAnnotationsResponse::class);
  }
}


class_alias(ProjectsLocationsDatasetsDataItemsAnnotations::class, 'Google_Service_Aiplatform_Resource_ProjectsLocationsDatasetsDataItemsAnnotations');
