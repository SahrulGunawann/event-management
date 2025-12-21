<?php


namespace Google\Service\SecureSourceManager\Resource;

use Google\Service\SecureSourceManager\BranchRule;
use Google\Service\SecureSourceManager\ListBranchRulesResponse;
use Google\Service\SecureSourceManager\Operation;


class ProjectsLocationsRepositoriesBranchRules extends \Google\Service\Resource
{
  
  public function create($parent, BranchRule $postBody, $optParams = [])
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
    return $this->call('get', [$params], BranchRule::class);
  }
  
  public function listProjectsLocationsRepositoriesBranchRules($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListBranchRulesResponse::class);
  }
  
  public function patch($name, BranchRule $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
}


class_alias(ProjectsLocationsRepositoriesBranchRules::class, 'Google_Service_SecureSourceManager_Resource_ProjectsLocationsRepositoriesBranchRules');
