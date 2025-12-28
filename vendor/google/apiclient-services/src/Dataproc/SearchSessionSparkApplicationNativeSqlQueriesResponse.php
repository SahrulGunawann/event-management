<?php


namespace Google\Service\Dataproc;

class SearchSessionSparkApplicationNativeSqlQueriesResponse extends \Google\Collection
{
  protected $collection_key = 'sparkApplicationNativeSqlQueries';
  
  public $nextPageToken;
  protected $sparkApplicationNativeSqlQueriesType = NativeSqlExecutionUiData::class;
  protected $sparkApplicationNativeSqlQueriesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setSparkApplicationNativeSqlQueries($sparkApplicationNativeSqlQueries)
  {
    $this->sparkApplicationNativeSqlQueries = $sparkApplicationNativeSqlQueries;
  }
  
  public function getSparkApplicationNativeSqlQueries()
  {
    return $this->sparkApplicationNativeSqlQueries;
  }
}


class_alias(SearchSessionSparkApplicationNativeSqlQueriesResponse::class, 'Google_Service_Dataproc_SearchSessionSparkApplicationNativeSqlQueriesResponse');
