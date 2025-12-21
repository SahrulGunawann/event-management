<?php


namespace Google\Service\CloudObservability\Resource;

use Google\Service\CloudObservability\ListTraceScopesResponse;
use Google\Service\CloudObservability\ObservabilityEmpty;
use Google\Service\CloudObservability\TraceScope;


class ProjectsLocationsTraceScopes extends \Google\Service\Resource
{
  
  public function create($parent, TraceScope $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], TraceScope::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], ObservabilityEmpty::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], TraceScope::class);
  }
  
  public function listProjectsLocationsTraceScopes($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListTraceScopesResponse::class);
  }
  
  public function patch($name, TraceScope $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], TraceScope::class);
  }
}


class_alias(ProjectsLocationsTraceScopes::class, 'Google_Service_CloudObservability_Resource_ProjectsLocationsTraceScopes');
