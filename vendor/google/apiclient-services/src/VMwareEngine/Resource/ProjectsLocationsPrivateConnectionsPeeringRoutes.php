<?php


namespace Google\Service\VMwareEngine\Resource;

use Google\Service\VMwareEngine\ListPrivateConnectionPeeringRoutesResponse;


class ProjectsLocationsPrivateConnectionsPeeringRoutes extends \Google\Service\Resource
{
  
  public function listProjectsLocationsPrivateConnectionsPeeringRoutes($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListPrivateConnectionPeeringRoutesResponse::class);
  }
}


class_alias(ProjectsLocationsPrivateConnectionsPeeringRoutes::class, 'Google_Service_VMwareEngine_Resource_ProjectsLocationsPrivateConnectionsPeeringRoutes');
