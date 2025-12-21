<?php


namespace Google\Service\DiscoveryEngine\Resource;

use Google\Service\DiscoveryEngine\GoogleCloudDiscoveryengineV1ListCustomModelsResponse;


class ProjectsLocationsCollectionsDataStoresCustomModels extends \Google\Service\Resource
{
  
  public function listProjectsLocationsCollectionsDataStoresCustomModels($dataStore, $optParams = [])
  {
    $params = ['dataStore' => $dataStore];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudDiscoveryengineV1ListCustomModelsResponse::class);
  }
}


class_alias(ProjectsLocationsCollectionsDataStoresCustomModels::class, 'Google_Service_DiscoveryEngine_Resource_ProjectsLocationsCollectionsDataStoresCustomModels');
