<?php


namespace Google\Service\ArtifactRegistry\Resource;

use Google\Service\ArtifactRegistry\ListLocationsResponse;
use Google\Service\ArtifactRegistry\Location;
use Google\Service\ArtifactRegistry\VPCSCConfig;


class ProjectsLocations extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Location::class);
  }
  
  public function getVpcscConfig($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('getVpcscConfig', [$params], VPCSCConfig::class);
  }
  
  public function listProjectsLocations($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListLocationsResponse::class);
  }
  
  public function updateVpcscConfig($name, VPCSCConfig $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('updateVpcscConfig', [$params], VPCSCConfig::class);
  }
}


class_alias(ProjectsLocations::class, 'Google_Service_ArtifactRegistry_Resource_ProjectsLocations');
