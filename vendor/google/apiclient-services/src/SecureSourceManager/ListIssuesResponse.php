<?php


namespace Google\Service\SecureSourceManager;

class ListIssuesResponse extends \Google\Collection
{
  protected $collection_key = 'issues';
  protected $issuesType = Issue::class;
  protected $issuesDataType = 'array';
  
  public $nextPageToken;

  
  public function setIssues($issues)
  {
    $this->issues = $issues;
  }
  
  public function getIssues()
  {
    return $this->issues;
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


class_alias(ListIssuesResponse::class, 'Google_Service_SecureSourceManager_ListIssuesResponse');
