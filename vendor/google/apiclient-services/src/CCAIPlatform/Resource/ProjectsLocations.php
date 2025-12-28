<?php


namespace Google\Service\CCAIPlatform\Resource;

use Google\Service\CCAIPlatform\ContactCenterQuota;
use Google\Service\CCAIPlatform\GenerateShiftsRequest;
use Google\Service\CCAIPlatform\ListLocationsResponse;
use Google\Service\CCAIPlatform\Location;
use Google\Service\CCAIPlatform\Operation;


class ProjectsLocations extends \Google\Service\Resource
{
  
  public function generateShifts($parent, GenerateShiftsRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('generateShifts', [$params], Operation::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Location::class);
  }
  
  public function listProjectsLocations($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListLocationsResponse::class);
  }
  
  public function queryContactCenterQuota($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('queryContactCenterQuota', [$params], ContactCenterQuota::class);
  }
}


class_alias(ProjectsLocations::class, 'Google_Service_CCAIPlatform_Resource_ProjectsLocations');
