<?php


namespace Google\Service\VMwareEngine\Resource;

use Google\Service\VMwareEngine\FetchNetworkPolicyExternalAddressesResponse;
use Google\Service\VMwareEngine\ListNetworkPoliciesResponse;
use Google\Service\VMwareEngine\NetworkPolicy;
use Google\Service\VMwareEngine\Operation;


class ProjectsLocationsNetworkPolicies extends \Google\Service\Resource
{
  
  public function create($parent, NetworkPolicy $postBody, $optParams = [])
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
  
  public function fetchExternalAddresses($networkPolicy, $optParams = [])
  {
    $params = ['networkPolicy' => $networkPolicy];
    $params = array_merge($params, $optParams);
    return $this->call('fetchExternalAddresses', [$params], FetchNetworkPolicyExternalAddressesResponse::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], NetworkPolicy::class);
  }
  
  public function listProjectsLocationsNetworkPolicies($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListNetworkPoliciesResponse::class);
  }
  
  public function patch($name, NetworkPolicy $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
}


class_alias(ProjectsLocationsNetworkPolicies::class, 'Google_Service_VMwareEngine_Resource_ProjectsLocationsNetworkPolicies');
