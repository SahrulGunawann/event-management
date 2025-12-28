<?php


namespace Google\Service\Contentwarehouse\Resource;

use Google\Service\Contentwarehouse\GoogleCloudContentwarehouseV1InitializeProjectRequest;
use Google\Service\Contentwarehouse\GoogleCloudContentwarehouseV1ProjectStatus;
use Google\Service\Contentwarehouse\GoogleCloudContentwarehouseV1RunPipelineRequest;
use Google\Service\Contentwarehouse\GoogleLongrunningOperation;


class ProjectsLocations extends \Google\Service\Resource
{
  
  public function getStatus($location, $optParams = [])
  {
    $params = ['location' => $location];
    $params = array_merge($params, $optParams);
    return $this->call('getStatus', [$params], GoogleCloudContentwarehouseV1ProjectStatus::class);
  }
  
  public function initialize($location, GoogleCloudContentwarehouseV1InitializeProjectRequest $postBody, $optParams = [])
  {
    $params = ['location' => $location, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('initialize', [$params], GoogleLongrunningOperation::class);
  }
  
  public function runPipeline($name, GoogleCloudContentwarehouseV1RunPipelineRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('runPipeline', [$params], GoogleLongrunningOperation::class);
  }
}


class_alias(ProjectsLocations::class, 'Google_Service_Contentwarehouse_Resource_ProjectsLocations');
