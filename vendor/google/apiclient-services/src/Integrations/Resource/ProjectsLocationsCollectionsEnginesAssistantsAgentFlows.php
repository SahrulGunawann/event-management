<?php


namespace Google\Service\Integrations\Resource;

use Google\Service\Integrations\GoogleCloudIntegrationsV1alphaAgentFlow;
use Google\Service\Integrations\GoogleCloudIntegrationsV1alphaGenerateAgentFlowRequest;
use Google\Service\Integrations\GoogleCloudIntegrationsV1alphaGenerateAgentFlowResponse;
use Google\Service\Integrations\GoogleCloudIntegrationsV1alphaGenerateAndUpdateAgentFlowRequest;
use Google\Service\Integrations\GoogleCloudIntegrationsV1alphaGenerateAndUpdateAgentFlowResponse;
use Google\Service\Integrations\GoogleCloudIntegrationsV1alphaListAgentFlowsResponse;
use Google\Service\Integrations\GoogleProtobufEmpty;


class ProjectsLocationsCollectionsEnginesAssistantsAgentFlows extends \Google\Service\Resource
{
  
  public function create($parent, GoogleCloudIntegrationsV1alphaAgentFlow $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], GoogleCloudIntegrationsV1alphaAgentFlow::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], GoogleProtobufEmpty::class);
  }
  
  public function generate($parent, GoogleCloudIntegrationsV1alphaGenerateAgentFlowRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('generate', [$params], GoogleCloudIntegrationsV1alphaGenerateAgentFlowResponse::class);
  }
  
  public function generateAndUpdate($name, GoogleCloudIntegrationsV1alphaGenerateAndUpdateAgentFlowRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('generateAndUpdate', [$params], GoogleCloudIntegrationsV1alphaGenerateAndUpdateAgentFlowResponse::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleCloudIntegrationsV1alphaAgentFlow::class);
  }
  
  public function listProjectsLocationsCollectionsEnginesAssistantsAgentFlows($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudIntegrationsV1alphaListAgentFlowsResponse::class);
  }
  
  public function patch($name, GoogleCloudIntegrationsV1alphaAgentFlow $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], GoogleCloudIntegrationsV1alphaAgentFlow::class);
  }
}


class_alias(ProjectsLocationsCollectionsEnginesAssistantsAgentFlows::class, 'Google_Service_Integrations_Resource_ProjectsLocationsCollectionsEnginesAssistantsAgentFlows');
