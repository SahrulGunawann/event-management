<?php


namespace Google\Service\Aiplatform\Resource;

use Google\Service\Aiplatform\GoogleCloudAiplatformV1ImportModelEvaluationRequest;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1ListModelEvaluationsResponse;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1ModelEvaluation;


class ProjectsLocationsModelsEvaluations extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleCloudAiplatformV1ModelEvaluation::class);
  }
  
  public function import($parent, GoogleCloudAiplatformV1ImportModelEvaluationRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('import', [$params], GoogleCloudAiplatformV1ModelEvaluation::class);
  }
  
  public function listProjectsLocationsModelsEvaluations($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudAiplatformV1ListModelEvaluationsResponse::class);
  }
}


class_alias(ProjectsLocationsModelsEvaluations::class, 'Google_Service_Aiplatform_Resource_ProjectsLocationsModelsEvaluations');
