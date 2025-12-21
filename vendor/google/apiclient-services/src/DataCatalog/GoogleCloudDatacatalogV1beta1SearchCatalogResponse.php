<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1beta1SearchCatalogResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  public $nextPageToken;
  protected $resultsType = GoogleCloudDatacatalogV1beta1SearchCatalogResult::class;
  protected $resultsDataType = 'array';
  public $unreachable;

  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setResults($results)
  {
    $this->results = $results;
  }
  
  public function getResults()
  {
    return $this->results;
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


class_alias(GoogleCloudDatacatalogV1beta1SearchCatalogResponse::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1beta1SearchCatalogResponse');
