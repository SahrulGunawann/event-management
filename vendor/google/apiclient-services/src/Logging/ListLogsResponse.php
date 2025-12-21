<?php


namespace Google\Service\Logging;

class ListLogsResponse extends \Google\Collection
{
  protected $collection_key = 'logNames';
  
  public $logNames;
  
  public $nextPageToken;

  
  public function setLogNames($logNames)
  {
    $this->logNames = $logNames;
  }
  
  public function getLogNames()
  {
    return $this->logNames;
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


class_alias(ListLogsResponse::class, 'Google_Service_Logging_ListLogsResponse');
