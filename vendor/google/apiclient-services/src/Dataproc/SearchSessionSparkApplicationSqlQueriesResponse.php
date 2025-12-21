<?php


namespace Google\Service\Dataproc;

class SearchSessionSparkApplicationSqlQueriesResponse extends \Google\Collection
{
  protected $collection_key = 'sparkApplicationSqlQueries';
  
  public $nextPageToken;
  protected $sparkApplicationSqlQueriesType = SqlExecutionUiData::class;
  protected $sparkApplicationSqlQueriesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setSparkApplicationSqlQueries($sparkApplicationSqlQueries)
  {
    $this->sparkApplicationSqlQueries = $sparkApplicationSqlQueries;
  }
  
  public function getSparkApplicationSqlQueries()
  {
    return $this->sparkApplicationSqlQueries;
  }
}


class_alias(SearchSessionSparkApplicationSqlQueriesResponse::class, 'Google_Service_Dataproc_SearchSessionSparkApplicationSqlQueriesResponse');
