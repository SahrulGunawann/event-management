<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1ListAsyncQueriesResponse extends \Google\Collection
{
  protected $collection_key = 'queries';
  protected $queriesType = GoogleCloudApigeeV1AsyncQuery::class;
  protected $queriesDataType = 'array';

  
  public function setQueries($queries)
  {
    $this->queries = $queries;
  }
  
  public function getQueries()
  {
    return $this->queries;
  }
}


class_alias(GoogleCloudApigeeV1ListAsyncQueriesResponse::class, 'Google_Service_Apigee_GoogleCloudApigeeV1ListAsyncQueriesResponse');
