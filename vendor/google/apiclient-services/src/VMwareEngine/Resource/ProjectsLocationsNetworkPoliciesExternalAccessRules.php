<?php


namespace Google\Service\VMwareEngine\Resource;

use Google\Service\VMwareEngine\ExternalAccessRule;
use Google\Service\VMwareEngine\ListExternalAccessRulesResponse;
use Google\Service\VMwareEngine\Operation;


class ProjectsLocationsNetworkPoliciesExternalAccessRules extends \Google\Service\Resource
{
  
  public function create($parent, ExternalAccessRule $postBody, $optParams = [])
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
    return $this->call('get', [$params], ExternalAccessRule::class);
  }
  
  public function listProjectsLocationsNetworkPoliciesExternalAccessRules($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListExternalAccessRulesResponse::class);
  }
  
  public function patch($name, ExternalAccessRule $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
}


class_alias(ProjectsLocationsNetworkPoliciesExternalAccessRules::class, 'Google_Service_VMwareEngine_Resource_ProjectsLocationsNetworkPoliciesExternalAccessRules');
