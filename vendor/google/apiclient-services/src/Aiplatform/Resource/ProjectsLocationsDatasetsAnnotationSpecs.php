<?php


namespace Google\Service\Aiplatform\Resource;

use Google\Service\Aiplatform\GoogleCloudAiplatformV1AnnotationSpec;


class ProjectsLocationsDatasetsAnnotationSpecs extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleCloudAiplatformV1AnnotationSpec::class);
  }
}


class_alias(ProjectsLocationsDatasetsAnnotationSpecs::class, 'Google_Service_Aiplatform_Resource_ProjectsLocationsDatasetsAnnotationSpecs');
