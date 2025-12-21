<?php


namespace Google\Service\SecureSourceManager;

class ListPullRequestsResponse extends \Google\Collection
{
  protected $collection_key = 'pullRequests';
  
  public $nextPageToken;
  protected $pullRequestsType = PullRequest::class;
  protected $pullRequestsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setPullRequests($pullRequests)
  {
    $this->pullRequests = $pullRequests;
  }
  
  public function getPullRequests()
  {
    return $this->pullRequests;
  }
}


class_alias(ListPullRequestsResponse::class, 'Google_Service_SecureSourceManager_ListPullRequestsResponse');
