<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\NetworkProfile;
use Google\Service\Compute\NetworkProfilesListResponse;


class NetworkProfiles extends \Google\Service\Resource
{
  
  public function get($project, $networkProfile, $optParams = [])
  {
    $params = ['project' => $project, 'networkProfile' => $networkProfile];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], NetworkProfile::class);
  }
  
  public function listNetworkProfiles($project, $optParams = [])
  {
    $params = ['project' => $project];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], NetworkProfilesListResponse::class);
  }
}


class_alias(NetworkProfiles::class, 'Google_Service_Compute_Resource_NetworkProfiles');
