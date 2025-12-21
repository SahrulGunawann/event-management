<?php


namespace Google\Service\ManagedKafka\Resource;

use Google\Service\ManagedKafka\Acl;
use Google\Service\ManagedKafka\AclEntry;
use Google\Service\ManagedKafka\AddAclEntryResponse;
use Google\Service\ManagedKafka\ListAclsResponse;
use Google\Service\ManagedKafka\ManagedkafkaEmpty;
use Google\Service\ManagedKafka\RemoveAclEntryResponse;


class ProjectsLocationsClustersAcls extends \Google\Service\Resource
{
  
  public function addAclEntry($acl, AclEntry $postBody, $optParams = [])
  {
    $params = ['acl' => $acl, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('addAclEntry', [$params], AddAclEntryResponse::class);
  }
  
  public function create($parent, Acl $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], Acl::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], ManagedkafkaEmpty::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Acl::class);
  }
  
  public function listProjectsLocationsClustersAcls($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListAclsResponse::class);
  }
  
  public function patch($name, Acl $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Acl::class);
  }
  
  public function removeAclEntry($acl, AclEntry $postBody, $optParams = [])
  {
    $params = ['acl' => $acl, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('removeAclEntry', [$params], RemoveAclEntryResponse::class);
  }
}


class_alias(ProjectsLocationsClustersAcls::class, 'Google_Service_ManagedKafka_Resource_ProjectsLocationsClustersAcls');
