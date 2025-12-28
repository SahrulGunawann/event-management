<?php


namespace Google\Service\APIhub\Resource;

use Google\Service\APIhub\GoogleCloudApihubV1DiscoveredApiOperation;
use Google\Service\APIhub\GoogleCloudApihubV1ListDiscoveredApiOperationsResponse;


class ProjectsLocationsDiscoveredApiObservationsDiscoveredApiOperations extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleCloudApihubV1DiscoveredApiOperation::class);
  }
  
  public function listProjectsLocationsDiscoveredApiObservationsDiscoveredApiOperations($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudApihubV1ListDiscoveredApiOperationsResponse::class);
  }
}


class_alias(ProjectsLocationsDiscoveredApiObservationsDiscoveredApiOperations::class, 'Google_Service_APIhub_Resource_ProjectsLocationsDiscoveredApiObservationsDiscoveredApiOperations');
