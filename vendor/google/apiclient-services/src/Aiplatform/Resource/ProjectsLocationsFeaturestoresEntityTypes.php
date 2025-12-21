<?php


namespace Google\Service\Aiplatform\Resource;

use Google\Service\Aiplatform\GoogleCloudAiplatformV1DeleteFeatureValuesRequest;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1EntityType;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1ExportFeatureValuesRequest;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1ImportFeatureValuesRequest;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1ListEntityTypesResponse;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1ReadFeatureValuesRequest;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1ReadFeatureValuesResponse;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1StreamingReadFeatureValuesRequest;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1WriteFeatureValuesRequest;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1WriteFeatureValuesResponse;
use Google\Service\Aiplatform\GoogleIamV1Policy;
use Google\Service\Aiplatform\GoogleIamV1SetIamPolicyRequest;
use Google\Service\Aiplatform\GoogleIamV1TestIamPermissionsResponse;
use Google\Service\Aiplatform\GoogleLongrunningOperation;


class ProjectsLocationsFeaturestoresEntityTypes extends \Google\Service\Resource
{
  
  public function create($parent, GoogleCloudAiplatformV1EntityType $postBody, $optParams = [])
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
  
  public function deleteFeatureValues($entityType, GoogleCloudAiplatformV1DeleteFeatureValuesRequest $postBody, $optParams = [])
  {
    $params = ['entityType' => $entityType, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('deleteFeatureValues', [$params], GoogleLongrunningOperation::class);
  }
  
  public function exportFeatureValues($entityType, GoogleCloudAiplatformV1ExportFeatureValuesRequest $postBody, $optParams = [])
  {
    $params = ['entityType' => $entityType, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('exportFeatureValues', [$params], GoogleLongrunningOperation::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleCloudAiplatformV1EntityType::class);
  }
  
  public function getIamPolicy($resource, $optParams = [])
  {
    $params = ['resource' => $resource];
    $params = array_merge($params, $optParams);
    return $this->call('getIamPolicy', [$params], GoogleIamV1Policy::class);
  }
  
  public function importFeatureValues($entityType, GoogleCloudAiplatformV1ImportFeatureValuesRequest $postBody, $optParams = [])
  {
    $params = ['entityType' => $entityType, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('importFeatureValues', [$params], GoogleLongrunningOperation::class);
  }
  
  public function listProjectsLocationsFeaturestoresEntityTypes($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudAiplatformV1ListEntityTypesResponse::class);
  }
  
  public function patch($name, GoogleCloudAiplatformV1EntityType $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], GoogleCloudAiplatformV1EntityType::class);
  }
  
  public function readFeatureValues($entityType, GoogleCloudAiplatformV1ReadFeatureValuesRequest $postBody, $optParams = [])
  {
    $params = ['entityType' => $entityType, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('readFeatureValues', [$params], GoogleCloudAiplatformV1ReadFeatureValuesResponse::class);
  }
  
  public function setIamPolicy($resource, GoogleIamV1SetIamPolicyRequest $postBody, $optParams = [])
  {
    $params = ['resource' => $resource, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('setIamPolicy', [$params], GoogleIamV1Policy::class);
  }
  
  public function streamingReadFeatureValues($entityType, GoogleCloudAiplatformV1StreamingReadFeatureValuesRequest $postBody, $optParams = [])
  {
    $params = ['entityType' => $entityType, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('streamingReadFeatureValues', [$params], GoogleCloudAiplatformV1ReadFeatureValuesResponse::class);
  }
  
  public function testIamPermissions($resource, $optParams = [])
  {
    $params = ['resource' => $resource];
    $params = array_merge($params, $optParams);
    return $this->call('testIamPermissions', [$params], GoogleIamV1TestIamPermissionsResponse::class);
  }
  
  public function writeFeatureValues($entityType, GoogleCloudAiplatformV1WriteFeatureValuesRequest $postBody, $optParams = [])
  {
    $params = ['entityType' => $entityType, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('writeFeatureValues', [$params], GoogleCloudAiplatformV1WriteFeatureValuesResponse::class);
  }
}


class_alias(ProjectsLocationsFeaturestoresEntityTypes::class, 'Google_Service_Aiplatform_Resource_ProjectsLocationsFeaturestoresEntityTypes');
