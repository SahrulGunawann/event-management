<?php


namespace Google\Service\Aiplatform\Resource;

use Google\Service\Aiplatform\GoogleCloudAiplatformV1AddContextArtifactsAndExecutionsRequest;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1AddContextArtifactsAndExecutionsResponse;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1AddContextChildrenRequest;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1AddContextChildrenResponse;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1Context;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1LineageSubgraph;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1ListContextsResponse;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1PurgeContextsRequest;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1RemoveContextChildrenRequest;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1RemoveContextChildrenResponse;
use Google\Service\Aiplatform\GoogleLongrunningOperation;


class ProjectsLocationsMetadataStoresContexts extends \Google\Service\Resource
{
  
  public function addContextArtifactsAndExecutions($context, GoogleCloudAiplatformV1AddContextArtifactsAndExecutionsRequest $postBody, $optParams = [])
  {
    $params = ['context' => $context, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('addContextArtifactsAndExecutions', [$params], GoogleCloudAiplatformV1AddContextArtifactsAndExecutionsResponse::class);
  }
  
  public function addContextChildren($context, GoogleCloudAiplatformV1AddContextChildrenRequest $postBody, $optParams = [])
  {
    $params = ['context' => $context, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('addContextChildren', [$params], GoogleCloudAiplatformV1AddContextChildrenResponse::class);
  }
  
  public function create($parent, GoogleCloudAiplatformV1Context $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], GoogleCloudAiplatformV1Context::class);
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
    return $this->call('get', [$params], GoogleCloudAiplatformV1Context::class);
  }
  
  public function listProjectsLocationsMetadataStoresContexts($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudAiplatformV1ListContextsResponse::class);
  }
  
  public function patch($name, GoogleCloudAiplatformV1Context $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], GoogleCloudAiplatformV1Context::class);
  }
  
  public function purge($parent, GoogleCloudAiplatformV1PurgeContextsRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('purge', [$params], GoogleLongrunningOperation::class);
  }
  
  public function queryContextLineageSubgraph($context, $optParams = [])
  {
    $params = ['context' => $context];
    $params = array_merge($params, $optParams);
    return $this->call('queryContextLineageSubgraph', [$params], GoogleCloudAiplatformV1LineageSubgraph::class);
  }
  
  public function removeContextChildren($context, GoogleCloudAiplatformV1RemoveContextChildrenRequest $postBody, $optParams = [])
  {
    $params = ['context' => $context, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('removeContextChildren', [$params], GoogleCloudAiplatformV1RemoveContextChildrenResponse::class);
  }
}


class_alias(ProjectsLocationsMetadataStoresContexts::class, 'Google_Service_Aiplatform_Resource_ProjectsLocationsMetadataStoresContexts');
