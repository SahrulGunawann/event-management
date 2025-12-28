<?php


namespace Google\Service\NetworkSecurity\Resource;

use Google\Service\NetworkSecurity\DnsThreatDetector;
use Google\Service\NetworkSecurity\ListDnsThreatDetectorsResponse;
use Google\Service\NetworkSecurity\NetworksecurityEmpty;


class ProjectsLocationsDnsThreatDetectors extends \Google\Service\Resource
{
  
  public function create($parent, DnsThreatDetector $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], DnsThreatDetector::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], NetworksecurityEmpty::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], DnsThreatDetector::class);
  }
  
  public function listProjectsLocationsDnsThreatDetectors($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListDnsThreatDetectorsResponse::class);
  }
  
  public function patch($name, DnsThreatDetector $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], DnsThreatDetector::class);
  }
}


class_alias(ProjectsLocationsDnsThreatDetectors::class, 'Google_Service_NetworkSecurity_Resource_ProjectsLocationsDnsThreatDetectors');
