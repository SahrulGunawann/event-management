<?php


namespace Google\Service\CloudRun\Resource;

use Google\Service\CloudRun\DomainMapping;
use Google\Service\CloudRun\ListDomainMappingsResponse;
use Google\Service\CloudRun\Status;


class ProjectsLocationsDomainmappings extends \Google\Service\Resource
{
  
  public function create($parent, DomainMapping $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], DomainMapping::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Status::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], DomainMapping::class);
  }
  
  public function listProjectsLocationsDomainmappings($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListDomainMappingsResponse::class);
  }
}


class_alias(ProjectsLocationsDomainmappings::class, 'Google_Service_CloudRun_Resource_ProjectsLocationsDomainmappings');
