<?php


namespace Google\Service\Integrations\Resource;

use Google\Service\Integrations\GoogleCloudIntegrationsV1alphaListExecutionSnapshotsResponse;


class ProjectsLocationsProductsIntegrationsExecutionsnapshots extends \Google\Service\Resource
{
  
  public function listProjectsLocationsProductsIntegrationsExecutionsnapshots($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudIntegrationsV1alphaListExecutionSnapshotsResponse::class);
  }
}


class_alias(ProjectsLocationsProductsIntegrationsExecutionsnapshots::class, 'Google_Service_Integrations_Resource_ProjectsLocationsProductsIntegrationsExecutionsnapshots');
