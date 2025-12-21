<?php


namespace Google\Service\Aiplatform\Resource;

use Google\Service\Aiplatform\GoogleCloudAiplatformV1ListMetadataSchemasResponse;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1MetadataSchema;


class ProjectsLocationsMetadataStoresMetadataSchemas extends \Google\Service\Resource
{
  
  public function create($parent, GoogleCloudAiplatformV1MetadataSchema $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], GoogleCloudAiplatformV1MetadataSchema::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleCloudAiplatformV1MetadataSchema::class);
  }
  
  public function listProjectsLocationsMetadataStoresMetadataSchemas($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudAiplatformV1ListMetadataSchemasResponse::class);
  }
}


class_alias(ProjectsLocationsMetadataStoresMetadataSchemas::class, 'Google_Service_Aiplatform_Resource_ProjectsLocationsMetadataStoresMetadataSchemas');
