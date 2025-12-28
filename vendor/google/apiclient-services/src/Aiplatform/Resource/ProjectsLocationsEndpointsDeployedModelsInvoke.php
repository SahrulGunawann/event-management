<?php


namespace Google\Service\Aiplatform\Resource;

use Google\Service\Aiplatform\GoogleApiHttpBody;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1InvokeRequest;


class ProjectsLocationsEndpointsDeployedModelsInvoke extends \Google\Service\Resource
{
  
  public function invoke($endpoint, $deployedModelId, $invokeId, GoogleCloudAiplatformV1InvokeRequest $postBody, $optParams = [])
  {
    $params = ['endpoint' => $endpoint, 'deployedModelId' => $deployedModelId, 'invokeId' => $invokeId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('invoke', [$params], GoogleApiHttpBody::class);
  }
}


class_alias(ProjectsLocationsEndpointsDeployedModelsInvoke::class, 'Google_Service_Aiplatform_Resource_ProjectsLocationsEndpointsDeployedModelsInvoke');
