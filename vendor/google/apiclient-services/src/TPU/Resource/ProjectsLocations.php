<?php


namespace Google\Service\TPU\Resource;

use Google\Service\TPU\GenerateServiceIdentityRequest;
use Google\Service\TPU\GenerateServiceIdentityResponse;
use Google\Service\TPU\ListLocationsResponse;
use Google\Service\TPU\Location;


class ProjectsLocations extends \Google\Service\Resource
{
  
  public function generateServiceIdentity($parent, GenerateServiceIdentityRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('generateServiceIdentity', [$params], GenerateServiceIdentityResponse::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Location::class);
  }
  
  public function listProjectsLocations($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListLocationsResponse::class);
  }
}


class_alias(ProjectsLocations::class, 'Google_Service_TPU_Resource_ProjectsLocations');
