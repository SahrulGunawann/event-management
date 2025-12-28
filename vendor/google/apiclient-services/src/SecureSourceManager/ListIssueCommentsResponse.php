<?php


namespace Google\Service\SecureSourceManager;

class ListIssueCommentsResponse extends \Google\Collection
{
  protected $collection_key = 'issueComments';
  protected $issueCommentsType = IssueComment::class;
  protected $issueCommentsDataType = 'array';
  
  public $nextPageToken;

  
  public function setIssueComments($issueComments)
  {
    $this->issueComments = $issueComments;
  }
  
  public function getIssueComments()
  {
    return $this->issueComments;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(ListIssueCommentsResponse::class, 'Google_Service_SecureSourceManager_ListIssueCommentsResponse');
