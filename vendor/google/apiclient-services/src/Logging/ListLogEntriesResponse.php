<?php


namespace Google\Service\Logging;

class ListLogEntriesResponse extends \Google\Collection
{
  protected $collection_key = 'entries';
  protected $entriesType = LogEntry::class;
  protected $entriesDataType = 'array';
  
  public $nextPageToken;

  
  public function setEntries($entries)
  {
    $this->entries = $entries;
  }
  
  public function getEntries()
  {
    return $this->entries;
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


class_alias(ListLogEntriesResponse::class, 'Google_Service_Logging_ListLogEntriesResponse');
