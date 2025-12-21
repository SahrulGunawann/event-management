<?php


namespace Google\Service\Logging;

class ListRecentQueriesResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $nextPageToken;
  protected $recentQueriesType = RecentQuery::class;
  protected $recentQueriesDataType = 'array';
  
  public $unreachable;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setRecentQueries($recentQueries)
  {
    $this->recentQueries = $recentQueries;
  }
  
  public function getRecentQueries()
  {
    return $this->recentQueries;
  }
  
  public function setUnreachable($unreachable)
  {
    $this->unreachable = $unreachable;
  }
  
  public function getUnreachable()
  {
    return $this->unreachable;
  }
}


class_alias(ListRecentQueriesResponse::class, 'Google_Service_Logging_ListRecentQueriesResponse');
