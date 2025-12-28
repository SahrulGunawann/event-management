<?php


namespace Google\Service\GKEHub\Resource;

use Google\Service\GKEHub\ListMembershipFeaturesResponse;
use Google\Service\GKEHub\MembershipFeature;
use Google\Service\GKEHub\Operation;


class ProjectsLocationsMembershipsFeatures extends \Google\Service\Resource
{
  
  public function create($parent, MembershipFeature $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], Operation::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Operation::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], MembershipFeature::class);
  }
  
  public function listProjectsLocationsMembershipsFeatures($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListMembershipFeaturesResponse::class);
  }
  
  public function patch($name, MembershipFeature $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
}


class_alias(ProjectsLocationsMembershipsFeatures::class, 'Google_Service_GKEHub_Resource_ProjectsLocationsMembershipsFeatures');
