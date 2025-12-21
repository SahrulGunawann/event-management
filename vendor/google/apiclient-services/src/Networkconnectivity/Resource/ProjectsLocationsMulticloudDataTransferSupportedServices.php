<?php


namespace Google\Service\Networkconnectivity\Resource;

use Google\Service\Networkconnectivity\ListMulticloudDataTransferSupportedServicesResponse;
use Google\Service\Networkconnectivity\MulticloudDataTransferSupportedService;


class ProjectsLocationsMulticloudDataTransferSupportedServices extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], MulticloudDataTransferSupportedService::class);
  }
  
  public function listProjectsLocationsMulticloudDataTransferSupportedServices($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListMulticloudDataTransferSupportedServicesResponse::class);
  }
}


class_alias(ProjectsLocationsMulticloudDataTransferSupportedServices::class, 'Google_Service_Networkconnectivity_Resource_ProjectsLocationsMulticloudDataTransferSupportedServices');
