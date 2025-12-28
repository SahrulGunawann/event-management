<?php


namespace Google\Service\NetworkSecurity\Resource;

use Google\Service\NetworkSecurity\ListTlsInspectionPoliciesResponse;
use Google\Service\NetworkSecurity\Operation;
use Google\Service\NetworkSecurity\TlsInspectionPolicy;


class ProjectsLocationsTlsInspectionPolicies extends \Google\Service\Resource
{
  
  public function create($parent, TlsInspectionPolicy $postBody, $optParams = [])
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
    return $this->call('get', [$params], TlsInspectionPolicy::class);
  }
  
  public function listProjectsLocationsTlsInspectionPolicies($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListTlsInspectionPoliciesResponse::class);
  }
  
  public function patch($name, TlsInspectionPolicy $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
}


class_alias(ProjectsLocationsTlsInspectionPolicies::class, 'Google_Service_NetworkSecurity_Resource_ProjectsLocationsTlsInspectionPolicies');
