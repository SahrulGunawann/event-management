<?php


namespace Google\Service\Aiplatform\Resource;

use Google\Service\Aiplatform\GoogleCloudAiplatformV1ListPersistentResourcesResponse;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1PersistentResource;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1RebootPersistentResourceRequest;
use Google\Service\Aiplatform\GoogleLongrunningOperation;


class ProjectsLocationsPersistentResources extends \Google\Service\Resource
{
  
  public function create($parent, GoogleCloudAiplatformV1PersistentResource $postBody, $optParams = [])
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
    return $this->call('get', [$params], GoogleCloudAiplatformV1PersistentResource::class);
  }
  
  public function listProjectsLocationsPersistentResources($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudAiplatformV1ListPersistentResourcesResponse::class);
  }
  
  public function patch($name, GoogleCloudAiplatformV1PersistentResource $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], GoogleLongrunningOperation::class);
  }
  
  public function reboot($name, GoogleCloudAiplatformV1RebootPersistentResourceRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('reboot', [$params], GoogleLongrunningOperation::class);
  }
}


class_alias(ProjectsLocationsPersistentResources::class, 'Google_Service_Aiplatform_Resource_ProjectsLocationsPersistentResources');
