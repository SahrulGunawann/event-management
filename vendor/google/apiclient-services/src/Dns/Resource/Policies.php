<?php


namespace Google\Service\Dns\Resource;

use Google\Service\Dns\PoliciesListResponse;
use Google\Service\Dns\PoliciesPatchResponse;
use Google\Service\Dns\PoliciesUpdateResponse;
use Google\Service\Dns\Policy;


class Policies extends \Google\Service\Resource
{
  
  public function create($project, Policy $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], Policy::class);
  }
  
  public function delete($project, $policy, $optParams = [])
  {
    $params = ['project' => $project, 'policy' => $policy];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function get($project, $policy, $optParams = [])
  {
    $params = ['project' => $project, 'policy' => $policy];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Policy::class);
  }
  
  public function listPolicies($project, $optParams = [])
  {
    $params = ['project' => $project];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], PoliciesListResponse::class);
  }
  
  public function patch($project, $policy, Policy $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'policy' => $policy, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], PoliciesPatchResponse::class);
  }
  
  public function update($project, $policy, Policy $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'policy' => $policy, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], PoliciesUpdateResponse::class);
  }
}


class_alias(Policies::class, 'Google_Service_Dns_Resource_Policies');
