<?php


namespace Google\Service\Networkconnectivity\Resource;

use Google\Service\Networkconnectivity\ListRemoteTransportProfilesResponse;
use Google\Service\Networkconnectivity\RemoteTransportProfile;


class ProjectsLocationsRemoteTransportProfiles extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], RemoteTransportProfile::class);
  }
  
  public function listProjectsLocationsRemoteTransportProfiles($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListRemoteTransportProfilesResponse::class);
  }
}


class_alias(ProjectsLocationsRemoteTransportProfiles::class, 'Google_Service_Networkconnectivity_Resource_ProjectsLocationsRemoteTransportProfiles');
