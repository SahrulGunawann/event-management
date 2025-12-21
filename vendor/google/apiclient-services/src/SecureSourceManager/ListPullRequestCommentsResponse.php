<?php


namespace Google\Service\SecureSourceManager;

class ListPullRequestCommentsResponse extends \Google\Collection
{
  protected $collection_key = 'pullRequestComments';
  
  public $nextPageToken;
  protected $pullRequestCommentsType = PullRequestComment::class;
  protected $pullRequestCommentsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setPullRequestComments($pullRequestComments)
  {
    $this->pullRequestComments = $pullRequestComments;
  }
  
  public function getPullRequestComments()
  {
    return $this->pullRequestComments;
  }
}


class_alias(ListPullRequestCommentsResponse::class, 'Google_Service_SecureSourceManager_ListPullRequestCommentsResponse');
