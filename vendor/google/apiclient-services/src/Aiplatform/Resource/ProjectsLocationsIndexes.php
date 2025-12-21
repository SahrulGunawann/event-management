<?php


namespace Google\Service\Aiplatform\Resource;

use Google\Service\Aiplatform\GoogleCloudAiplatformV1Index;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1ListIndexesResponse;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1RemoveDatapointsRequest;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1RemoveDatapointsResponse;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1UpsertDatapointsRequest;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1UpsertDatapointsResponse;
use Google\Service\Aiplatform\GoogleLongrunningOperation;


class ProjectsLocationsIndexes extends \Google\Service\Resource
{
  
  public function create($parent, GoogleCloudAiplatformV1Index $postBody, $optParams = [])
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
    return $this->call('get', [$params], GoogleCloudAiplatformV1Index::class);
  }
  
  public function listProjectsLocationsIndexes($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudAiplatformV1ListIndexesResponse::class);
  }
  
  public function patch($name, GoogleCloudAiplatformV1Index $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], GoogleLongrunningOperation::class);
  }
  
  public function removeDatapoints($index, GoogleCloudAiplatformV1RemoveDatapointsRequest $postBody, $optParams = [])
  {
    $params = ['index' => $index, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('removeDatapoints', [$params], GoogleCloudAiplatformV1RemoveDatapointsResponse::class);
  }
  
  public function upsertDatapoints($index, GoogleCloudAiplatformV1UpsertDatapointsRequest $postBody, $optParams = [])
  {
    $params = ['index' => $index, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('upsertDatapoints', [$params], GoogleCloudAiplatformV1UpsertDatapointsResponse::class);
  }
}


class_alias(ProjectsLocationsIndexes::class, 'Google_Service_Aiplatform_Resource_ProjectsLocationsIndexes');
