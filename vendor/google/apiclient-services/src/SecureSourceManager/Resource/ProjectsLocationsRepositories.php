<?php


namespace Google\Service\SecureSourceManager\Resource;

use Google\Service\SecureSourceManager\FetchBlobResponse;
use Google\Service\SecureSourceManager\FetchTreeResponse;
use Google\Service\SecureSourceManager\ListRepositoriesResponse;
use Google\Service\SecureSourceManager\Operation;
use Google\Service\SecureSourceManager\Policy;
use Google\Service\SecureSourceManager\Repository;
use Google\Service\SecureSourceManager\SetIamPolicyRequest;
use Google\Service\SecureSourceManager\TestIamPermissionsRequest;
use Google\Service\SecureSourceManager\TestIamPermissionsResponse;


class ProjectsLocationsRepositories extends \Google\Service\Resource
{
  
  public function create($parent, Repository $postBody, $optParams = [])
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
  
  public function fetchBlob($repository, $optParams = [])
  {
    $params = ['repository' => $repository];
    $params = array_merge($params, $optParams);
    return $this->call('fetchBlob', [$params], FetchBlobResponse::class);
  }
  
  public function fetchTree($repository, $optParams = [])
  {
    $params = ['repository' => $repository];
    $params = array_merge($params, $optParams);
    return $this->call('fetchTree', [$params], FetchTreeResponse::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Repository::class);
  }
  
  public function getIamPolicy($resource, $optParams = [])
  {
    $params = ['resource' => $resource];
    $params = array_merge($params, $optParams);
    return $this->call('getIamPolicy', [$params], Policy::class);
  }
  
  public function listProjectsLocationsRepositories($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListRepositoriesResponse::class);
  }
  
  public function patch($name, Repository $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
  
  public function setIamPolicy($resource, SetIamPolicyRequest $postBody, $optParams = [])
  {
    $params = ['resource' => $resource, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('setIamPolicy', [$params], Policy::class);
  }
  
  public function testIamPermissions($resource, TestIamPermissionsRequest $postBody, $optParams = [])
  {
    $params = ['resource' => $resource, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('testIamPermissions', [$params], TestIamPermissionsResponse::class);
  }
}


class_alias(ProjectsLocationsRepositories::class, 'Google_Service_SecureSourceManager_Resource_ProjectsLocationsRepositories');
