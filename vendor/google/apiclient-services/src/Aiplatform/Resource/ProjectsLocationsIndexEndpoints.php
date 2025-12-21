<?php


namespace Google\Service\Aiplatform\Resource;

use Google\Service\Aiplatform\GoogleCloudAiplatformV1DeployIndexRequest;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1DeployedIndex;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1FindNeighborsRequest;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1FindNeighborsResponse;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1IndexEndpoint;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1ListIndexEndpointsResponse;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1ReadIndexDatapointsRequest;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1ReadIndexDatapointsResponse;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1UndeployIndexRequest;
use Google\Service\Aiplatform\GoogleLongrunningOperation;


class ProjectsLocationsIndexEndpoints extends \Google\Service\Resource
{
  
  public function create($parent, GoogleCloudAiplatformV1IndexEndpoint $postBody, $optParams = [])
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
  
  public function deployIndex($indexEndpoint, GoogleCloudAiplatformV1DeployIndexRequest $postBody, $optParams = [])
  {
    $params = ['indexEndpoint' => $indexEndpoint, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('deployIndex', [$params], GoogleLongrunningOperation::class);
  }
  
  public function findNeighbors($indexEndpoint, GoogleCloudAiplatformV1FindNeighborsRequest $postBody, $optParams = [])
  {
    $params = ['indexEndpoint' => $indexEndpoint, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('findNeighbors', [$params], GoogleCloudAiplatformV1FindNeighborsResponse::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleCloudAiplatformV1IndexEndpoint::class);
  }
  
  public function listProjectsLocationsIndexEndpoints($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudAiplatformV1ListIndexEndpointsResponse::class);
  }
  
  public function mutateDeployedIndex($indexEndpoint, GoogleCloudAiplatformV1DeployedIndex $postBody, $optParams = [])
  {
    $params = ['indexEndpoint' => $indexEndpoint, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('mutateDeployedIndex', [$params], GoogleLongrunningOperation::class);
  }
  
  public function patch($name, GoogleCloudAiplatformV1IndexEndpoint $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], GoogleCloudAiplatformV1IndexEndpoint::class);
  }
  
  public function readIndexDatapoints($indexEndpoint, GoogleCloudAiplatformV1ReadIndexDatapointsRequest $postBody, $optParams = [])
  {
    $params = ['indexEndpoint' => $indexEndpoint, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('readIndexDatapoints', [$params], GoogleCloudAiplatformV1ReadIndexDatapointsResponse::class);
  }
  
  public function undeployIndex($indexEndpoint, GoogleCloudAiplatformV1UndeployIndexRequest $postBody, $optParams = [])
  {
    $params = ['indexEndpoint' => $indexEndpoint, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('undeployIndex', [$params], GoogleLongrunningOperation::class);
  }
}


class_alias(ProjectsLocationsIndexEndpoints::class, 'Google_Service_Aiplatform_Resource_ProjectsLocationsIndexEndpoints');
