<?php


namespace Google\Service\Integrations\Resource;

use Google\Service\Integrations\GoogleCloudIntegrationsV1alphaListRuntimeActionSchemasResponse;


class ProjectsLocationsConnectionsRuntimeActionSchemas extends \Google\Service\Resource
{
  
  public function listProjectsLocationsConnectionsRuntimeActionSchemas($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudIntegrationsV1alphaListRuntimeActionSchemasResponse::class);
  }
}


class_alias(ProjectsLocationsConnectionsRuntimeActionSchemas::class, 'Google_Service_Integrations_Resource_ProjectsLocationsConnectionsRuntimeActionSchemas');
