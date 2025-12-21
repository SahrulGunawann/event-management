<?php


namespace Google\Service\NetAppFiles\Resource;

use Google\Service\NetAppFiles\ListQuotaRulesResponse;
use Google\Service\NetAppFiles\Operation;
use Google\Service\NetAppFiles\QuotaRule;


class ProjectsLocationsVolumesQuotaRules extends \Google\Service\Resource
{
  
  public function create($parent, QuotaRule $postBody, $optParams = [])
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
    return $this->call('get', [$params], QuotaRule::class);
  }
  
  public function listProjectsLocationsVolumesQuotaRules($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListQuotaRulesResponse::class);
  }
  
  public function patch($name, QuotaRule $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
}


class_alias(ProjectsLocationsVolumesQuotaRules::class, 'Google_Service_NetAppFiles_Resource_ProjectsLocationsVolumesQuotaRules');
