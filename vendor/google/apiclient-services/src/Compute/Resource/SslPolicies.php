<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\Operation;
use Google\Service\Compute\SslPoliciesAggregatedList;
use Google\Service\Compute\SslPoliciesList;
use Google\Service\Compute\SslPoliciesListAvailableFeaturesResponse;
use Google\Service\Compute\SslPolicy;


class SslPolicies extends \Google\Service\Resource
{
  
  public function aggregatedList($project, $optParams = [])
  {
    $params = ['project' => $project];
    $params = array_merge($params, $optParams);
    return $this->call('aggregatedList', [$params], SslPoliciesAggregatedList::class);
  }
  
  public function delete($project, $sslPolicy, $optParams = [])
  {
    $params = ['project' => $project, 'sslPolicy' => $sslPolicy];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Operation::class);
  }
  
  public function get($project, $sslPolicy, $optParams = [])
  {
    $params = ['project' => $project, 'sslPolicy' => $sslPolicy];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], SslPolicy::class);
  }
  
  public function insert($project, SslPolicy $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Operation::class);
  }
  
  public function listSslPolicies($project, $optParams = [])
  {
    $params = ['project' => $project];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], SslPoliciesList::class);
  }
  
  public function listAvailableFeatures($project, $optParams = [])
  {
    $params = ['project' => $project];
    $params = array_merge($params, $optParams);
    return $this->call('listAvailableFeatures', [$params], SslPoliciesListAvailableFeaturesResponse::class);
  }
  
  public function patch($project, $sslPolicy, SslPolicy $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'sslPolicy' => $sslPolicy, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
}


class_alias(SslPolicies::class, 'Google_Service_Compute_Resource_SslPolicies');
