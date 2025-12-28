<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\Operation;
use Google\Service\Compute\SslPoliciesList;
use Google\Service\Compute\SslPoliciesListAvailableFeaturesResponse;
use Google\Service\Compute\SslPolicy;


class RegionSslPolicies extends \Google\Service\Resource
{
  
  public function delete($project, $region, $sslPolicy, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'sslPolicy' => $sslPolicy];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Operation::class);
  }
  
  public function get($project, $region, $sslPolicy, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'sslPolicy' => $sslPolicy];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], SslPolicy::class);
  }
  
  public function insert($project, $region, SslPolicy $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Operation::class);
  }
  
  public function listRegionSslPolicies($project, $region, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], SslPoliciesList::class);
  }
  
  public function listAvailableFeatures($project, $region, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region];
    $params = array_merge($params, $optParams);
    return $this->call('listAvailableFeatures', [$params], SslPoliciesListAvailableFeaturesResponse::class);
  }
  
  public function patch($project, $region, $sslPolicy, SslPolicy $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'sslPolicy' => $sslPolicy, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
}


class_alias(RegionSslPolicies::class, 'Google_Service_Compute_Resource_RegionSslPolicies');
