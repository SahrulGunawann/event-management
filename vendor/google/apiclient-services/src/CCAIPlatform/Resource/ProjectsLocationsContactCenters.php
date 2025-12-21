<?php


namespace Google\Service\CCAIPlatform\Resource;

use Google\Service\CCAIPlatform\ContactCenter;
use Google\Service\CCAIPlatform\ListContactCentersResponse;
use Google\Service\CCAIPlatform\Operation;


class ProjectsLocationsContactCenters extends \Google\Service\Resource
{
  
  public function create($parent, ContactCenter $postBody, $optParams = [])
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
    return $this->call('get', [$params], ContactCenter::class);
  }
  
  public function listProjectsLocationsContactCenters($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListContactCentersResponse::class);
  }
  
  public function patch($name, ContactCenter $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
}


class_alias(ProjectsLocationsContactCenters::class, 'Google_Service_CCAIPlatform_Resource_ProjectsLocationsContactCenters');
