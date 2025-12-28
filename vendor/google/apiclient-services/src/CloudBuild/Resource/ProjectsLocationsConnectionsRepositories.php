<?php


namespace Google\Service\CloudBuild\Resource;

use Google\Service\CloudBuild\BatchCreateRepositoriesRequest;
use Google\Service\CloudBuild\FetchGitRefsResponse;
use Google\Service\CloudBuild\FetchReadTokenRequest;
use Google\Service\CloudBuild\FetchReadTokenResponse;
use Google\Service\CloudBuild\FetchReadWriteTokenRequest;
use Google\Service\CloudBuild\FetchReadWriteTokenResponse;
use Google\Service\CloudBuild\ListRepositoriesResponse;
use Google\Service\CloudBuild\Operation;
use Google\Service\CloudBuild\Repository;


class ProjectsLocationsConnectionsRepositories extends \Google\Service\Resource
{
  
  public function accessReadToken($repository, FetchReadTokenRequest $postBody, $optParams = [])
  {
    $params = ['repository' => $repository, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('accessReadToken', [$params], FetchReadTokenResponse::class);
  }
  
  public function accessReadWriteToken($repository, FetchReadWriteTokenRequest $postBody, $optParams = [])
  {
    $params = ['repository' => $repository, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('accessReadWriteToken', [$params], FetchReadWriteTokenResponse::class);
  }
  
  public function batchCreate($parent, BatchCreateRepositoriesRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('batchCreate', [$params], Operation::class);
  }
  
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
  
  public function fetchGitRefs($repository, $optParams = [])
  {
    $params = ['repository' => $repository];
    $params = array_merge($params, $optParams);
    return $this->call('fetchGitRefs', [$params], FetchGitRefsResponse::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Repository::class);
  }
  
  public function listProjectsLocationsConnectionsRepositories($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListRepositoriesResponse::class);
  }
}


class_alias(ProjectsLocationsConnectionsRepositories::class, 'Google_Service_CloudBuild_Resource_ProjectsLocationsConnectionsRepositories');
