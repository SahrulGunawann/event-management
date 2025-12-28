<?php


namespace Google\Service\Aiplatform\Resource;

use Google\Service\Aiplatform\GoogleCloudAiplatformV1BatchMigrateResourcesRequest;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1SearchMigratableResourcesRequest;
use Google\Service\Aiplatform\GoogleCloudAiplatformV1SearchMigratableResourcesResponse;
use Google\Service\Aiplatform\GoogleLongrunningOperation;


class ProjectsLocationsMigratableResources extends \Google\Service\Resource
{
  
  public function batchMigrate($parent, GoogleCloudAiplatformV1BatchMigrateResourcesRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('batchMigrate', [$params], GoogleLongrunningOperation::class);
  }
  
  public function search($parent, GoogleCloudAiplatformV1SearchMigratableResourcesRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('search', [$params], GoogleCloudAiplatformV1SearchMigratableResourcesResponse::class);
  }
}


class_alias(ProjectsLocationsMigratableResources::class, 'Google_Service_Aiplatform_Resource_ProjectsLocationsMigratableResources');
