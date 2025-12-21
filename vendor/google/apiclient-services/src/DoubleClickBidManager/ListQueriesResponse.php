<?php


namespace Google\Service\DoubleClickBidManager;

class ListQueriesResponse extends \Google\Collection
{
  protected $collection_key = 'queries';
  
  public $nextPageToken;
  protected $queriesType = Query::class;
  protected $queriesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setQueries($queries)
  {
    $this->queries = $queries;
  }
  
  public function getQueries()
  {
    return $this->queries;
  }
}


class_alias(ListQueriesResponse::class, 'Google_Service_DoubleClickBidManager_ListQueriesResponse');
