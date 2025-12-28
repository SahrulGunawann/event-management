<?php


namespace Google\Service\DiscoveryEngine\Resource;

use Google\Service\DiscoveryEngine\GoogleLongrunningListOperationsResponse;
use Google\Service\DiscoveryEngine\GoogleLongrunningOperation;


class ProjectsLocationsCollectionsDataStoresModelsOperations extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleLongrunningOperation::class);
  }
  
  public function listProjectsLocationsCollectionsDataStoresModelsOperations($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleLongrunningListOperationsResponse::class);
  }
}


class_alias(ProjectsLocationsCollectionsDataStoresModelsOperations::class, 'Google_Service_DiscoveryEngine_Resource_ProjectsLocationsCollectionsDataStoresModelsOperations');
