<?php


namespace Google\Service\ToolResults;

class ListHistoriesResponse extends \Google\Collection
{
  protected $collection_key = 'histories';
  protected $historiesType = History::class;
  protected $historiesDataType = 'array';
  
  public $nextPageToken;

  
  public function setHistories($histories)
  {
    $this->histories = $histories;
  }
  
  public function getHistories()
  {
    return $this->histories;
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


class_alias(ListHistoriesResponse::class, 'Google_Service_ToolResults_ListHistoriesResponse');
