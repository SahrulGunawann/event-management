<?php


namespace Google\Service\Integrations\Resource;

use Google\Service\Integrations\GoogleCloudIntegrationsV1alphaLiftSuspensionRequest;
use Google\Service\Integrations\GoogleCloudIntegrationsV1alphaLiftSuspensionResponse;
use Google\Service\Integrations\GoogleCloudIntegrationsV1alphaListSuspensionsResponse;
use Google\Service\Integrations\GoogleCloudIntegrationsV1alphaResolveSuspensionRequest;
use Google\Service\Integrations\GoogleCloudIntegrationsV1alphaResolveSuspensionResponse;


class ProjectsLocationsProductsIntegrationsExecutionsSuspensions extends \Google\Service\Resource
{
  
  public function lift($name, GoogleCloudIntegrationsV1alphaLiftSuspensionRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('lift', [$params], GoogleCloudIntegrationsV1alphaLiftSuspensionResponse::class);
  }
  
  public function listProjectsLocationsProductsIntegrationsExecutionsSuspensions($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudIntegrationsV1alphaListSuspensionsResponse::class);
  }
  
  public function resolve($name, GoogleCloudIntegrationsV1alphaResolveSuspensionRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('resolve', [$params], GoogleCloudIntegrationsV1alphaResolveSuspensionResponse::class);
  }
}


class_alias(ProjectsLocationsProductsIntegrationsExecutionsSuspensions::class, 'Google_Service_Integrations_Resource_ProjectsLocationsProductsIntegrationsExecutionsSuspensions');
