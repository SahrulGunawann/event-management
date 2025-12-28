<?php


namespace Google\Service\Gmail;

class ListHistoryResponse extends \Google\Collection
{
  protected $collection_key = 'history';
  protected $historyType = History::class;
  protected $historyDataType = 'array';
  
  public $historyId;
  
  public $nextPageToken;

  
  public function setHistory($history)
  {
    $this->history = $history;
  }
  
  public function getHistory()
  {
    return $this->history;
  }
  
  public function setHistoryId($historyId)
  {
    $this->historyId = $historyId;
  }
  
  public function getHistoryId()
  {
    return $this->historyId;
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


class_alias(ListHistoryResponse::class, 'Google_Service_Gmail_ListHistoryResponse');
