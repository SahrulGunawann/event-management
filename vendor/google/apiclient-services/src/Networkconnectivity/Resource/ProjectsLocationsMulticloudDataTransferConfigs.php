<?php


namespace Google\Service\Networkconnectivity\Resource;

use Google\Service\Networkconnectivity\GoogleLongrunningOperation;
use Google\Service\Networkconnectivity\ListMulticloudDataTransferConfigsResponse;
use Google\Service\Networkconnectivity\MulticloudDataTransferConfig;


class ProjectsLocationsMulticloudDataTransferConfigs extends \Google\Service\Resource
{
  
  public function create($parent, MulticloudDataTransferConfig $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], GoogleLongrunningOperation::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], GoogleLongrunningOperation::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], MulticloudDataTransferConfig::class);
  }
  
  public function listProjectsLocationsMulticloudDataTransferConfigs($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListMulticloudDataTransferConfigsResponse::class);
  }
  
  public function patch($name, MulticloudDataTransferConfig $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], GoogleLongrunningOperation::class);
  }
}


class_alias(ProjectsLocationsMulticloudDataTransferConfigs::class, 'Google_Service_Networkconnectivity_Resource_ProjectsLocationsMulticloudDataTransferConfigs');
