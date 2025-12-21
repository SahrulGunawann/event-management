<?php


namespace Google\Service\Networkconnectivity\Resource;

use Google\Service\Networkconnectivity\Destination;
use Google\Service\Networkconnectivity\GoogleLongrunningOperation;
use Google\Service\Networkconnectivity\ListDestinationsResponse;


class ProjectsLocationsMulticloudDataTransferConfigsDestinations extends \Google\Service\Resource
{
  
  public function create($parent, Destination $postBody, $optParams = [])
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
    return $this->call('get', [$params], Destination::class);
  }
  
  public function listProjectsLocationsMulticloudDataTransferConfigsDestinations($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListDestinationsResponse::class);
  }
  
  public function patch($name, Destination $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], GoogleLongrunningOperation::class);
  }
}


class_alias(ProjectsLocationsMulticloudDataTransferConfigsDestinations::class, 'Google_Service_Networkconnectivity_Resource_ProjectsLocationsMulticloudDataTransferConfigsDestinations');
