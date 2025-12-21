<?php


namespace Google\Service\SecurityCommandCenter;

class ListFindingsResponse extends \Google\Collection
{
  protected $collection_key = 'listFindingsResults';
  protected $listFindingsResultsType = ListFindingsResult::class;
  protected $listFindingsResultsDataType = 'array';
  
  public $nextPageToken;
  
  public $readTime;
  
  public $totalSize;

  
  public function setListFindingsResults($listFindingsResults)
  {
    $this->listFindingsResults = $listFindingsResults;
  }
  
  public function getListFindingsResults()
  {
    return $this->listFindingsResults;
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


class_alias(ListFindingsResponse::class, 'Google_Service_SecurityCommandCenter_ListFindingsResponse');
