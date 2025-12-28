<?php


namespace Google\Service\Document\Resource;

use Google\Service\Document\GoogleCloudDocumentaiV1ListProcessorTypesResponse;
use Google\Service\Document\GoogleCloudDocumentaiV1ProcessorType;


class ProjectsLocationsProcessorTypes extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleCloudDocumentaiV1ProcessorType::class);
  }
  
  public function listProjectsLocationsProcessorTypes($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleCloudDocumentaiV1ListProcessorTypesResponse::class);
  }
}


class_alias(ProjectsLocationsProcessorTypes::class, 'Google_Service_Document_Resource_ProjectsLocationsProcessorTypes');
