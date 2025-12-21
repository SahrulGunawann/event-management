<?php


namespace Google\Service\Aiplatform\Resource;

use Google\Service\Aiplatform\GoogleApiHttpBody;


class ProjectsLocationsEndpointsGoogleScience extends \Google\Service\Resource
{
  
  public function inference($endpoint, GoogleApiHttpBody $postBody, $optParams = [])
  {
    $params = ['endpoint' => $endpoint, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('inference', [$params], GoogleApiHttpBody::class);
  }
}


class_alias(ProjectsLocationsEndpointsGoogleScience::class, 'Google_Service_Aiplatform_Resource_ProjectsLocationsEndpointsGoogleScience');
