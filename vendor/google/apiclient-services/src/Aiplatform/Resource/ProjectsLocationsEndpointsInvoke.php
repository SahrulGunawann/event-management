<?php


namespace Google\Service\Aiplatform\Resource;

use Google\Service\Aiplatform\GoogleApiHttpBody;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1InvokeRequest;


class ProjectsLocationsEndpointsInvoke extends \Google\Service\Resource
{
  
  public function invoke($endpoint, $invokeId, GoogleCloudAiplatformV1InvokeRequest $postBody, $optParams = [])
  {
    $params = ['endpoint' => $endpoint, 'invokeId' => $invokeId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('invoke', [$params], GoogleApiHttpBody::class);
  }
}


class_alias(ProjectsLocationsEndpointsInvoke::class, 'Google_Service_Aiplatform_Resource_ProjectsLocationsEndpointsInvoke');
