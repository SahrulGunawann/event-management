<?php


namespace Google\Service\Aiplatform\Resource;

use Google\Service\Aiplatform\GoogleCloudAiplatformV1CreateDeploymentResourcePoolRequest;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1DeploymentResourcePool;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1ListDeploymentResourcePoolsResponse;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1QueryDeployedModelsResponse;
use Google\Service\Aiplatform\GoogleLongrunningOperation;


class ProjectsLocationsDeploymentResourcePools extends \Google\Service\Resource
{
  
  public function create($parent, GoogleCloudAiplatformV1CreateDeploymentResourcePoolRequest $postBody, $optParams = [])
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
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleCloudAiplatformV1DeploymentResourcePool::class);
  }
  
  public function listProjectsLocationsDeploymentResourcePools($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudAiplatformV1ListDeploymentResourcePoolsResponse::class);
  }
  
  public function patch($name, GoogleCloudAiplatformV1DeploymentResourcePool $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], GoogleLongrunningOperation::class);
  }
  
  public function queryDeployedModels($deploymentResourcePool, $optParams = [])
  {
    $params = ['deploymentResourcePool' => $deploymentResourcePool];
    $params = array_merge($params, $optParams);
    return $this->call('queryDeployedModels', [$params], GoogleCloudAiplatformV1QueryDeployedModelsResponse::class);
  }
}


class_alias(ProjectsLocationsDeploymentResourcePools::class, 'Google_Service_Aiplatform_Resource_ProjectsLocationsDeploymentResourcePools');
