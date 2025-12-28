<?php


namespace Google\Service\Container\Resource;

use Google\Service\Container\ListUsableSubnetworksResponse;


class ProjectsAggregatedUsableSubnetworks extends \Google\Service\Resource
{
  
  public function listProjectsAggregatedUsableSubnetworks($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListUsableSubnetworksResponse::class);
  }
}


class_alias(ProjectsAggregatedUsableSubnetworks::class, 'Google_Service_Container_Resource_ProjectsAggregatedUsableSubnetworks');
