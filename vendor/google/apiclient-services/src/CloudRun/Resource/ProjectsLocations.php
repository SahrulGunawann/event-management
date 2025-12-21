<?php


namespace Google\Service\CloudRun\Resource;

use Google\Service\CloudRun\GoogleCloudRunV2ExportImageRequest;
use Google\Service\CloudRun\GoogleCloudRunV2ExportImageResponse;
use Google\Service\CloudRun\GoogleCloudRunV2Metadata;


class ProjectsLocations extends \Google\Service\Resource
{
  
  public function exportImage($name, GoogleCloudRunV2ExportImageRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('exportImage', [$params], GoogleCloudRunV2ExportImageResponse::class);
  }
  
  public function exportImageMetadata($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('exportImageMetadata', [$params], GoogleCloudRunV2Metadata::class);
  }
  
  public function exportMetadata($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('exportMetadata', [$params], GoogleCloudRunV2Metadata::class);
  }
  
  public function exportProjectMetadata($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('exportProjectMetadata', [$params], GoogleCloudRunV2Metadata::class);
  }
}


class_alias(ProjectsLocations::class, 'Google_Service_CloudRun_Resource_ProjectsLocations');
