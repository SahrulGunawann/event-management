<?php


namespace Google\Service\Document\Resource;

use Google\Service\Document\GoogleCloudDocumentaiV1FetchProcessorTypesResponse;
use Google\Service\Document\GoogleCloudLocationListLocationsResponse;
use Google\Service\Document\GoogleCloudLocationLocation;


class ProjectsLocations extends \Google\Service\Resource
{
  
  public function fetchProcessorTypes($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('fetchProcessorTypes', [$params], GoogleCloudDocumentaiV1FetchProcessorTypesResponse::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleCloudLocationLocation::class);
  }
  
  public function listProjectsLocations($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudLocationListLocationsResponse::class);
  }
}


class_alias(ProjectsLocations::class, 'Google_Service_Document_Resource_ProjectsLocations');
