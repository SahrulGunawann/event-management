<?php


namespace Google\Service\FirebaseAppHosting\Resource;

use Google\Service\FirebaseAppHosting\ListRolloutsResponse;
use Google\Service\FirebaseAppHosting\Operation;
use Google\Service\FirebaseAppHosting\Rollout;


class ProjectsLocationsBackendsRollouts extends \Google\Service\Resource
{
  
  public function create($parent, Rollout $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], Operation::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Rollout::class);
  }
  
  public function listProjectsLocationsBackendsRollouts($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListRolloutsResponse::class);
  }
}


class_alias(ProjectsLocationsBackendsRollouts::class, 'Google_Service_FirebaseAppHosting_Resource_ProjectsLocationsBackendsRollouts');
