<?php


namespace Google\Service\FirebaseAppHosting\Resource;

use Google\Service\FirebaseAppHosting\Domain;
use Google\Service\FirebaseAppHosting\ListDomainsResponse;
use Google\Service\FirebaseAppHosting\Operation;


class ProjectsLocationsBackendsDomains extends \Google\Service\Resource
{
  
  public function create($parent, Domain $postBody, $optParams = [])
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
    return $this->call('get', [$params], Domain::class);
  }
  
  public function listProjectsLocationsBackendsDomains($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListDomainsResponse::class);
  }
  
  public function patch($name, Domain $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
}


class_alias(ProjectsLocationsBackendsDomains::class, 'Google_Service_FirebaseAppHosting_Resource_ProjectsLocationsBackendsDomains');
