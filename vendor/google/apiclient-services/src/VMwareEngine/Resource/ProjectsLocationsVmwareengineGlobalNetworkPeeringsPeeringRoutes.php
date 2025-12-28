<?php


namespace Google\Service\VMwareEngine\Resource;

use Google\Service\VMwareEngine\ListPeeringRoutesResponse;


class ProjectsLocationsVmwareengineGlobalNetworkPeeringsPeeringRoutes extends \Google\Service\Resource
{
  
  public function listProjectsLocationsVmwareengineGlobalNetworkPeeringsPeeringRoutes($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListPeeringRoutesResponse::class);
  }
}


class_alias(ProjectsLocationsVmwareengineGlobalNetworkPeeringsPeeringRoutes::class, 'Google_Service_VMwareEngine_Resource_ProjectsLocationsVmwareengineGlobalNetworkPeeringsPeeringRoutes');
