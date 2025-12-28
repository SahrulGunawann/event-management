<?php


namespace Google\Service\APIhub\Resource;

use Google\Service\APIhub\GoogleCloudApihubV1DiscoveredApiObservation;
use Google\Service\APIhub\GoogleCloudApihubV1ListDiscoveredApiObservationsResponse;


class ProjectsLocationsDiscoveredApiObservations extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleCloudApihubV1DiscoveredApiObservation::class);
  }
  
  public function listProjectsLocationsDiscoveredApiObservations($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudApihubV1ListDiscoveredApiObservationsResponse::class);
  }
}


class_alias(ProjectsLocationsDiscoveredApiObservations::class, 'Google_Service_APIhub_Resource_ProjectsLocationsDiscoveredApiObservations');
