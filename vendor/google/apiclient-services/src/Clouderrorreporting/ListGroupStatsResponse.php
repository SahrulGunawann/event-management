<?php


namespace Google\Service\Clouderrorreporting;

class ListGroupStatsResponse extends \Google\Collection
{
  protected $collection_key = 'errorGroupStats';
  protected $errorGroupStatsType = ErrorGroupStats::class;
  protected $errorGroupStatsDataType = 'array';
  
  public $nextPageToken;
  
  public $timeRangeBegin;

  
  public function setErrorGroupStats($errorGroupStats)
  {
    $this->errorGroupStats = $errorGroupStats;
  }
  
  public function getErrorGroupStats()
  {
    return $this->errorGroupStats;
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


class_alias(ListGroupStatsResponse::class, 'Google_Service_Clouderrorreporting_ListGroupStatsResponse');
