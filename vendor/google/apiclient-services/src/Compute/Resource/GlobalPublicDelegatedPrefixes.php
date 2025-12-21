<?php


namespace Google\Service\Compute\Resource;

use Google\Service\Compute\Operation;
use Google\Service\Compute\PublicDelegatedPrefix;
use Google\Service\Compute\PublicDelegatedPrefixList;


class GlobalPublicDelegatedPrefixes extends \Google\Service\Resource
{
  
  public function delete($project, $publicDelegatedPrefix, $optParams = [])
  {
    $params = ['project' => $project, 'publicDelegatedPrefix' => $publicDelegatedPrefix];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], Operation::class);
  }
  
  public function get($project, $publicDelegatedPrefix, $optParams = [])
  {
    $params = ['project' => $project, 'publicDelegatedPrefix' => $publicDelegatedPrefix];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], PublicDelegatedPrefix::class);
  }
  
  public function insert($project, PublicDelegatedPrefix $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], Operation::class);
  }
  
  public function listGlobalPublicDelegatedPrefixes($project, $optParams = [])
  {
    $params = ['project' => $project];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], PublicDelegatedPrefixList::class);
  }
  
  public function patch($project, $publicDelegatedPrefix, PublicDelegatedPrefix $postBody, $optParams = [])
  {
    $params = ['project' => $project, 'publicDelegatedPrefix' => $publicDelegatedPrefix, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
}


class_alias(GlobalPublicDelegatedPrefixes::class, 'Google_Service_Compute_Resource_GlobalPublicDelegatedPrefixes');
