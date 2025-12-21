<?php


namespace Google\Service\SaaSServiceManagement\Resource;

use Google\Service\SaaSServiceManagement\ListReplicationsInternalResponse;
use Google\Service\SaaSServiceManagement\ReplicationInternal;
use Google\Service\SaaSServiceManagement\SaasservicemgmtEmpty;


class ProjectsLocationsReplicationsInternal extends \Google\Service\Resource
{
  
  public function create($parent, ReplicationInternal $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], ReplicationInternal::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], SaasservicemgmtEmpty::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], ReplicationInternal::class);
  }
  
  public function listProjectsLocationsReplicationsInternal($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListReplicationsInternalResponse::class);
  }
  
  public function patch($name, ReplicationInternal $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], ReplicationInternal::class);
  }
}


class_alias(ProjectsLocationsReplicationsInternal::class, 'Google_Service_SaaSServiceManagement_Resource_ProjectsLocationsReplicationsInternal');
