<?php


namespace Google\Service\DiscoveryEngine\Resource;

use Google\Service\DiscoveryEngine\GoogleCloudDiscoveryengineV1BatchGetDocumentsMetadataResponse;


class ProjectsLocationsDataStoresBranches extends \Google\Service\Resource
{
  
  public function batchGetDocumentsMetadata($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('batchGetDocumentsMetadata', [$params], GoogleCloudDiscoveryengineV1BatchGetDocumentsMetadataResponse::class);
  }
}


class_alias(ProjectsLocationsDataStoresBranches::class, 'Google_Service_DiscoveryEngine_Resource_ProjectsLocationsDataStoresBranches');
