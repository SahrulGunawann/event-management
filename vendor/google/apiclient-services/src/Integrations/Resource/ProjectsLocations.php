<?php


namespace Google\Service\Integrations\Resource;

use Google\Service\Integrations\GoogleCloudIntegrationsV1alphaGenerateOpenApiSpecRequest;
use Google\Service\Integrations\GoogleCloudIntegrationsV1alphaGenerateOpenApiSpecResponse;
use Google\Service\Integrations\GoogleCloudIntegrationsV1alphaGetClientResponse;


class ProjectsLocations extends \Google\Service\Resource
{
  
  public function generateOpenApiSpec($name, GoogleCloudIntegrationsV1alphaGenerateOpenApiSpecRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('generateOpenApiSpec', [$params], GoogleCloudIntegrationsV1alphaGenerateOpenApiSpecResponse::class);
  }
  
  public function getClients($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('getClients', [$params], GoogleCloudIntegrationsV1alphaGetClientResponse::class);
  }
}


class_alias(ProjectsLocations::class, 'Google_Service_Integrations_Resource_ProjectsLocations');
