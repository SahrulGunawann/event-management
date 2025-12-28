<?php


namespace Google\Service\SecurityCommandCenter;

class GroupFindingsResponse extends \Google\Collection
{
  protected $collection_key = 'groupByResults';
  protected $groupByResultsType = GroupResult::class;
  protected $groupByResultsDataType = 'array';
  
  public $nextPageToken;
  
  public $readTime;
  
  public $totalSize;

  
  public function setGroupByResults($groupByResults)
  {
    $this->groupByResults = $groupByResults;
  }
  
  public function getGroupByResults()
  {
    return $this->groupByResults;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setReadTime($readTime)
  {
    $this->readTime = $readTime;
  }
  
  public function getReadTime()
  {
    return $this->readTime;
  }
  
  public function setTotalSize($totalSize)
  {
    $this->totalSize = $totalSize;
  }
  
  public function getTotalSize()
  {
    return $this->totalSize;
  }
}


class_alias(GroupFindingsResponse::class, 'Google_Service_SecurityCommandCenter_GroupFindingsResponse');
