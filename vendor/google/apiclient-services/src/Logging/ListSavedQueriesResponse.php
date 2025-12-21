<?php


namespace Google\Service\Logging;

class ListSavedQueriesResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $nextPageToken;
  protected $savedQueriesType = SavedQuery::class;
  protected $savedQueriesDataType = 'array';
  
  public $unreachable;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setSavedQueries($savedQueries)
  {
    $this->savedQueries = $savedQueries;
  }
  
  public function getSavedQueries()
  {
    return $this->savedQueries;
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


class_alias(ListSavedQueriesResponse::class, 'Google_Service_Logging_ListSavedQueriesResponse');
