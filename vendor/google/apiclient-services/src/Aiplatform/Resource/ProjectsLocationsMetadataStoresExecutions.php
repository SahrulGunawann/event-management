<?php


namespace Google\Service\Aiplatform\Resource;

use Google\Service\Aiplatform\GoogleCloudAiplatformV1AddExecutionEventsRequest;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1AddExecutionEventsResponse;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1Execution;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1LineageSubgraph;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1ListExecutionsResponse;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1PurgeExecutionsRequest;
use Google\Service\Aiplatform\GoogleLongrunningOperation;


class ProjectsLocationsMetadataStoresExecutions extends \Google\Service\Resource
{
  
  public function addExecutionEvents($execution, GoogleCloudAiplatformV1AddExecutionEventsRequest $postBody, $optParams = [])
  {
    $params = ['execution' => $execution, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('addExecutionEvents', [$params], GoogleCloudAiplatformV1AddExecutionEventsResponse::class);
  }
  
  public function create($parent, GoogleCloudAiplatformV1Execution $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], GoogleCloudAiplatformV1Execution::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], GoogleLongrunningOperation::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleCloudAiplatformV1Execution::class);
  }
  
  public function listProjectsLocationsMetadataStoresExecutions($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudAiplatformV1ListExecutionsResponse::class);
  }
  
  public function patch($name, GoogleCloudAiplatformV1Execution $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], GoogleCloudAiplatformV1Execution::class);
  }
  
  public function purge($parent, GoogleCloudAiplatformV1PurgeExecutionsRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('purge', [$params], GoogleLongrunningOperation::class);
  }
  
  public function queryExecutionInputsAndOutputs($execution, $optParams = [])
  {
    $params = ['execution' => $execution];
    $params = array_merge($params, $optParams);
    return $this->call('queryExecutionInputsAndOutputs', [$params], GoogleCloudAiplatformV1LineageSubgraph::class);
  }
}


class_alias(ProjectsLocationsMetadataStoresExecutions::class, 'Google_Service_Aiplatform_Resource_ProjectsLocationsMetadataStoresExecutions');
