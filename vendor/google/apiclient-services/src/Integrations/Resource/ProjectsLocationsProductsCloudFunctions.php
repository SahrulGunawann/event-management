<?php


namespace Google\Service\Integrations\Resource;

use Google\Service\Integrations\GoogleCloudIntegrationsV1alphaCreateCloudFunctionRequest;
use Google\Service\Integrations\GoogleCloudIntegrationsV1alphaCreateCloudFunctionResponse;


class ProjectsLocationsProductsCloudFunctions extends \Google\Service\Resource
{
  
  public function create($parent, GoogleCloudIntegrationsV1alphaCreateCloudFunctionRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], GoogleCloudIntegrationsV1alphaCreateCloudFunctionResponse::class);
  }
}


class_alias(ProjectsLocationsProductsCloudFunctions::class, 'Google_Service_Integrations_Resource_ProjectsLocationsProductsCloudFunctions');
