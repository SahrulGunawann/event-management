<?php


namespace Google\Service\SecureSourceManager\Resource;

use Google\Service\SecureSourceManager\CloseIssueRequest;
use Google\Service\SecureSourceManager\Issue;
use Google\Service\SecureSourceManager\ListIssuesResponse;
use Google\Service\SecureSourceManager\OpenIssueRequest;
use Google\Service\SecureSourceManager\Operation;


class ProjectsLocationsRepositoriesIssues extends \Google\Service\Resource
{
  
  public function close($name, CloseIssueRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('close', [$params], Operation::class);
  }
  
  public function create($parent, Issue $postBody, $optParams = [])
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
    return $this->call('get', [$params], Issue::class);
  }
  
  public function listProjectsLocationsRepositoriesIssues($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListIssuesResponse::class);
  }
  
  public function open($name, OpenIssueRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('open', [$params], Operation::class);
  }
  
  public function patch($name, Issue $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
}


class_alias(ProjectsLocationsRepositoriesIssues::class, 'Google_Service_SecureSourceManager_Resource_ProjectsLocationsRepositoriesIssues');
