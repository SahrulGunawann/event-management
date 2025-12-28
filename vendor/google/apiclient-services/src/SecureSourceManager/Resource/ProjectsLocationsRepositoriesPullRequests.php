<?php


namespace Google\Service\SecureSourceManager\Resource;

use Google\Service\SecureSourceManager\ClosePullRequestRequest;
use Google\Service\SecureSourceManager\ListPullRequestFileDiffsResponse;
use Google\Service\SecureSourceManager\ListPullRequestsResponse;
use Google\Service\SecureSourceManager\MergePullRequestRequest;
use Google\Service\SecureSourceManager\OpenPullRequestRequest;
use Google\Service\SecureSourceManager\Operation;
use Google\Service\SecureSourceManager\PullRequest;


class ProjectsLocationsRepositoriesPullRequests extends \Google\Service\Resource
{
  
  public function close($name, ClosePullRequestRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('close', [$params], Operation::class);
  }
  
  public function create($parent, PullRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], Operation::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], PullRequest::class);
  }
  
  public function listProjectsLocationsRepositoriesPullRequests($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListPullRequestsResponse::class);
  }
  
  public function listFileDiffs($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('listFileDiffs', [$params], ListPullRequestFileDiffsResponse::class);
  }
  
  public function merge($name, MergePullRequestRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('merge', [$params], Operation::class);
  }
  
  public function open($name, OpenPullRequestRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('open', [$params], Operation::class);
  }
  
  public function patch($name, PullRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
}


class_alias(ProjectsLocationsRepositoriesPullRequests::class, 'Google_Service_SecureSourceManager_Resource_ProjectsLocationsRepositoriesPullRequests');
