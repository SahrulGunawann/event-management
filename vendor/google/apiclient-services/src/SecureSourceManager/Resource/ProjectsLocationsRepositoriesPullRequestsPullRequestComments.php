<?php


namespace Google\Service\SecureSourceManager\Resource;

use Google\Service\SecureSourceManager\BatchCreatePullRequestCommentsRequest;
use Google\Service\SecureSourceManager\ListPullRequestCommentsResponse;
use Google\Service\SecureSourceManager\Operation;
use Google\Service\SecureSourceManager\PullRequestComment;
use Google\Service\SecureSourceManager\ResolvePullRequestCommentsRequest;
use Google\Service\SecureSourceManager\UnresolvePullRequestCommentsRequest;


class ProjectsLocationsRepositoriesPullRequestsPullRequestComments extends \Google\Service\Resource
{
  
  public function batchCreate($parent, BatchCreatePullRequestCommentsRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('batchCreate', [$params], Operation::class);
  }
  
  public function create($parent, PullRequestComment $postBody, $optParams = [])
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
    return $this->call('get', [$params], PullRequestComment::class);
  }
  
  public function listProjectsLocationsRepositoriesPullRequestsPullRequestComments($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListPullRequestCommentsResponse::class);
  }
  
  public function patch($name, PullRequestComment $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
  
  public function resolve($parent, ResolvePullRequestCommentsRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('resolve', [$params], Operation::class);
  }
  
  public function unresolve($parent, UnresolvePullRequestCommentsRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('unresolve', [$params], Operation::class);
  }
}


class_alias(ProjectsLocationsRepositoriesPullRequestsPullRequestComments::class, 'Google_Service_SecureSourceManager_Resource_ProjectsLocationsRepositoriesPullRequestsPullRequestComments');
