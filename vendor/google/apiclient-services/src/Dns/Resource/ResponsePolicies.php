<?php


namespace Google\Service\Dns\Resource;

use Google\Service\Dns\ResponsePoliciesListResponse;
use Google\Service\Dns\ResponsePoliciesPatchResponse;
use Google\Service\Dns\ResponsePoliciesUpdateResponse;
use Google\Service\Dns\ResponsePolicy;


class ResponsePolicies extends \Google\Service\Resource
{
  
  public function create($project, ResponsePolicy $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], ResponsePolicy::class);
  }
  
  public function delete($project, $responsePolicy, $optParams = [])
  {
    $params = ['project' => $project, 'responsePolicy' => $responsePolicy];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function get($project, $responsePolicy, $optParams = [])
  {
    $params = ['project' => $project, 'responsePolicy' => $responsePolicy];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], ResponsePolicy::class);
  }
  
  public function listResponsePolicies($project, $optParams = [])
  {
    $params = ['project' => $project];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ResponsePoliciesListResponse::class);
  }
  
  public function patch($project, $responsePolicy, ResponsePolicy $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'responsePolicy' => $responsePolicy, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], ResponsePoliciesPatchResponse::class);
  }
  
  public function update($project, $responsePolicy, ResponsePolicy $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'responsePolicy' => $responsePolicy, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], ResponsePoliciesUpdateResponse::class);
  }
}


class_alias(ResponsePolicies::class, 'Google_Service_Dns_Resource_ResponsePolicies');
