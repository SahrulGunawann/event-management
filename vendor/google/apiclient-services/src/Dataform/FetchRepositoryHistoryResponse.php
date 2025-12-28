<?php


namespace Google\Service\Dataform;

class FetchRepositoryHistoryResponse extends \Google\Collection
{
  protected $collection_key = 'commits';
  protected $commitsType = CommitLogEntry::class;
  protected $commitsDataType = 'array';
  
  public $nextPageToken;

  
  public function setCommits($commits)
  {
    $this->commits = $commits;
  }
  
  public function getCommits()
  {
    return $this->commits;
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


class_alias(FetchRepositoryHistoryResponse::class, 'Google_Service_Dataform_FetchRepositoryHistoryResponse');
