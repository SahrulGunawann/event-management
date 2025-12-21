<?php


namespace Google\Service\Eventarc\Resource;

use Google\Service\Eventarc\GoogleChannelConfig;
use Google\Service\Eventarc\ListLocationsResponse;
use Google\Service\Eventarc\Location;


class ProjectsLocations extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Location::class);
  }
  
  public function getGoogleChannelConfig($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('getGoogleChannelConfig', [$params], GoogleChannelConfig::class);
  }
  
  public function listProjectsLocations($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListLocationsResponse::class);
  }
  
  public function updateGoogleChannelConfig($name, GoogleChannelConfig $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('updateGoogleChannelConfig', [$params], GoogleChannelConfig::class);
  }
}


class_alias(ProjectsLocations::class, 'Google_Service_Eventarc_Resource_ProjectsLocations');
