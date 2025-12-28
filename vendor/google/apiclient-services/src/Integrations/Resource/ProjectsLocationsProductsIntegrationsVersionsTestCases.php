<?php


namespace Google\Service\Integrations\Resource;

use Google\Service\Integrations\GoogleCloudIntegrationsV1alphaListTestCasesResponse;


class ProjectsLocationsProductsIntegrationsVersionsTestCases extends \Google\Service\Resource
{
  
  public function listProjectsLocationsProductsIntegrationsVersionsTestCases($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudIntegrationsV1alphaListTestCasesResponse::class);
  }
}


class_alias(ProjectsLocationsProductsIntegrationsVersionsTestCases::class, 'Google_Service_Integrations_Resource_ProjectsLocationsProductsIntegrationsVersionsTestCases');
