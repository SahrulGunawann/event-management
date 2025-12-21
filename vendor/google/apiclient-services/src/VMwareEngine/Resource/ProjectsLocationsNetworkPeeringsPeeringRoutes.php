<?php


namespace Google\Service\VMwareEngine\Resource;

use Google\Service\VMwareEngine\ListPeeringRoutesResponse;


class ProjectsLocationsNetworkPeeringsPeeringRoutes extends \Google\Service\Resource
{
  
  public function listProjectsLocationsNetworkPeeringsPeeringRoutes($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListPeeringRoutesResponse::class);
  }
}


class_alias(ProjectsLocationsNetworkPeeringsPeeringRoutes::class, 'Google_Service_VMwareEngine_Resource_ProjectsLocationsNetworkPeeringsPeeringRoutes');
