<?php


namespace Google\Service\Aiplatform\Resource;

use Google\Service\Aiplatform\GoogleCloudAiplatformV1CachedContent;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1ListCachedContentsResponse;
use Google\Service\Aiplatform\GoogleProtobufEmpty;


class ProjectsLocationsCachedContents extends \Google\Service\Resource
{
  
  public function create($parent, GoogleCloudAiplatformV1CachedContent $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], GoogleCloudAiplatformV1CachedContent::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], GoogleProtobufEmpty::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleCloudAiplatformV1CachedContent::class);
  }
  
  public function listProjectsLocationsCachedContents($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudAiplatformV1ListCachedContentsResponse::class);
  }
  
  public function patch($name, GoogleCloudAiplatformV1CachedContent $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], GoogleCloudAiplatformV1CachedContent::class);
  }
}


class_alias(ProjectsLocationsCachedContents::class, 'Google_Service_Aiplatform_Resource_ProjectsLocationsCachedContents');
