<?php


namespace Google\Service\Aiplatform\Resource;

use Google\Service\Aiplatform\GoogleApiHttpBody;


class ProjectsLocationsEndpointsOpenapi extends \Google\Service\Resource
{
  
  public function embeddings($endpoint, GoogleApiHttpBody $postBody, $optParams = [])
  {
    $params = ['endpoint' => $endpoint, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('embeddings', [$params], GoogleApiHttpBody::class);
  }
}


class_alias(ProjectsLocationsEndpointsOpenapi::class, 'Google_Service_Aiplatform_Resource_ProjectsLocationsEndpointsOpenapi');
