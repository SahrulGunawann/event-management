<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\Operation;
use Google\Service\Compute\PublicDelegatedPrefix;
use Google\Service\Compute\PublicDelegatedPrefixAggregatedList;
use Google\Service\Compute\PublicDelegatedPrefixList;


class PublicDelegatedPrefixes extends \Google\Service\Resource
{
  
  public function aggregatedList($project, $optParams = [])
  {
    $params = ['project' => $project];
    $params = array_merge($params, $optParams);
    return $this->call('aggregatedList', [$params], PublicDelegatedPrefixAggregatedList::class);
  }
  
  public function announce($project, $region, $publicDelegatedPrefix, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'publicDelegatedPrefix' => $publicDelegatedPrefix];
    $params = array_merge($params, $optParams);
    return $this->call('announce', [$params], Operation::class);
  }
  
  public function delete($project, $region, $publicDelegatedPrefix, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'publicDelegatedPrefix' => $publicDelegatedPrefix];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Operation::class);
  }
  
  public function get($project, $region, $publicDelegatedPrefix, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'publicDelegatedPrefix' => $publicDelegatedPrefix];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], PublicDelegatedPrefix::class);
  }
  
  public function insert($project, $region, PublicDelegatedPrefix $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Operation::class);
  }
  
  public function listPublicDelegatedPrefixes($project, $region, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], PublicDelegatedPrefixList::class);
  }
  
  public function patch($project, $region, $publicDelegatedPrefix, PublicDelegatedPrefix $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'publicDelegatedPrefix' => $publicDelegatedPrefix, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
  
  public function withdraw($project, $region, $publicDelegatedPrefix, $optParams = [])
  {
    $params = ['project' => $project, 'region' => $region, 'publicDelegatedPrefix' => $publicDelegatedPrefix];
    $params = array_merge($params, $optParams);
    return $this->call('withdraw', [$params], Operation::class);
  }
}


class_alias(PublicDelegatedPrefixes::class, 'Google_Service_Compute_Resource_PublicDelegatedPrefixes');
