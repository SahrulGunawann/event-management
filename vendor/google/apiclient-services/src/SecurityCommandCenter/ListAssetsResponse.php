<?php


namespace Google\Service\SecurityCommandCenter;

class ListAssetsResponse extends \Google\Collection
{
  protected $collection_key = 'listAssetsResults';
  protected $listAssetsResultsType = ListAssetsResult::class;
  protected $listAssetsResultsDataType = 'array';
  
  public $nextPageToken;
  
  public $readTime;
  
  public $totalSize;

  
  public function setListAssetsResults($listAssetsResults)
  {
    $this->listAssetsResults = $listAssetsResults;
  }
  
  public function getListAssetsResults()
  {
    return $this->listAssetsResults;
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


class_alias(ListAssetsResponse::class, 'Google_Service_SecurityCommandCenter_ListAssetsResponse');
