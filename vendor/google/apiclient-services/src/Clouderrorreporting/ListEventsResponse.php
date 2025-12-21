<?php


namespace Google\Service\Clouderrorreporting;

class ListEventsResponse extends \Google\Collection
{
  protected $collection_key = 'errorEvents';
  protected $errorEventsType = ErrorEvent::class;
  protected $errorEventsDataType = 'array';
  
  public $nextPageToken;
  
  public $timeRangeBegin;

  
  public function setErrorEvents($errorEvents)
  {
    $this->errorEvents = $errorEvents;
  }
  
  public function getErrorEvents()
  {
    return $this->errorEvents;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setTimeRangeBegin($timeRangeBegin)
  {
    $this->timeRangeBegin = $timeRangeBegin;
  }
  
  public function getTimeRangeBegin()
  {
    return $this->timeRangeBegin;
  }
}


class_alias(ListEventsResponse::class, 'Google_Service_Clouderrorreporting_ListEventsResponse');
