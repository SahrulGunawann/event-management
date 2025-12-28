<?php


namespace Google\Service\Aiplatform\Resource;

use Google\Service\Aiplatform\GoogleCloudAiplatformV1GenerateMemoriesRequest;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1ListMemoriesResponse;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1Memory;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1PurgeMemoriesRequest;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1RetrieveMemoriesRequest;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1RetrieveMemoriesResponse;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1RollbackMemoryRequest;
use Google\Service\Aiplatform\GoogleLongrunningOperation;


class ProjectsLocationsReasoningEnginesMemories extends \Google\Service\Resource
{
  
  public function create($parent, GoogleCloudAiplatformV1Memory $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], GoogleLongrunningOperation::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], GoogleLongrunningOperation::class);
  }
  
  public function generate($parent, GoogleCloudAiplatformV1GenerateMemoriesRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('generate', [$params], GoogleLongrunningOperation::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleCloudAiplatformV1Memory::class);
  }
  
  public function listProjectsLocationsReasoningEnginesMemories($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudAiplatformV1ListMemoriesResponse::class);
  }
  
  public function patch($name, GoogleCloudAiplatformV1Memory $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], GoogleLongrunningOperation::class);
  }
  
  public function purge($parent, GoogleCloudAiplatformV1PurgeMemoriesRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('purge', [$params], GoogleLongrunningOperation::class);
  }
  
  public function retrieve($parent, GoogleCloudAiplatformV1RetrieveMemoriesRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('retrieve', [$params], GoogleCloudAiplatformV1RetrieveMemoriesResponse::class);
  }
  
  public function rollback($name, GoogleCloudAiplatformV1RollbackMemoryRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('rollback', [$params], GoogleLongrunningOperation::class);
  }
}


class_alias(ProjectsLocationsReasoningEnginesMemories::class, 'Google_Service_Aiplatform_Resource_ProjectsLocationsReasoningEnginesMemories');
