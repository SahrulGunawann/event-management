<?php


namespace Google\Service\IAMCredentials\Resource;

use Google\Service\IAMCredentials\WorkloadIdentityPoolAllowedLocations;


class ProjectsLocationsWorkloadIdentityPools extends \Google\Service\Resource
{
  
  public function getAllowedLocations($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('getAllowedLocations', [$params], WorkloadIdentityPoolAllowedLocations::class);
  }
}


class_alias(ProjectsLocationsWorkloadIdentityPools::class, 'Google_Service_IAMCredentials_Resource_ProjectsLocationsWorkloadIdentityPools');
