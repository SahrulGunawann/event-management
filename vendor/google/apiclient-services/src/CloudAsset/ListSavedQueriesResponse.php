<?php


namespace Google\Service\CloudAsset;

class ListSavedQueriesResponse extends \Google\Collection
{
  protected $collection_key = 'savedQueries';
  
  public $nextPageToken;
  protected $savedQueriesType = SavedQuery::class;
  protected $savedQueriesDataType = 'array';

  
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
}


class_alias(ListSavedQueriesResponse::class, 'Google_Service_CloudAsset_ListSavedQueriesResponse');
