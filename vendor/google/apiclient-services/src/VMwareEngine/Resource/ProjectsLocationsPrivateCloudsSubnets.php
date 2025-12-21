<?php


namespace Google\Service\VMwareEngine\Resource;

use Google\Service\VMwareEngine\ListSubnetsResponse;
use Google\Service\VMwareEngine\Operation;
use Google\Service\VMwareEngine\Subnet;


class ProjectsLocationsPrivateCloudsSubnets extends \Google\Service\Resource
{
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Subnet::class);
  }
  
  public function listProjectsLocationsPrivateCloudsSubnets($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListSubnetsResponse::class);
  }
  
  public function patch($name, Subnet $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
}


class_alias(ProjectsLocationsPrivateCloudsSubnets::class, 'Google_Service_VMwareEngine_Resource_ProjectsLocationsPrivateCloudsSubnets');
