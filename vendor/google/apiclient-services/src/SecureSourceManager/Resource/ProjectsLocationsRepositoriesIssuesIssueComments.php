<?php


namespace Google\Service\SecureSourceManager\Resource;

use Google\Service\SecureSourceManager\IssueComment;
use Google\Service\SecureSourceManager\ListIssueCommentsResponse;
use Google\Service\SecureSourceManager\Operation;


class ProjectsLocationsRepositoriesIssuesIssueComments extends \Google\Service\Resource
{
  
  public function create($parent, IssueComment $postBody, $optParams = [])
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
    return $this->call('get', [$params], IssueComment::class);
  }
  
  public function listProjectsLocationsRepositoriesIssuesIssueComments($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListIssueCommentsResponse::class);
  }
  
  public function patch($name, IssueComment $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('patch', [$params], Operation::class);
  }
}


class_alias(ProjectsLocationsRepositoriesIssuesIssueComments::class, 'Google_Service_SecureSourceManager_Resource_ProjectsLocationsRepositoriesIssuesIssueComments');
