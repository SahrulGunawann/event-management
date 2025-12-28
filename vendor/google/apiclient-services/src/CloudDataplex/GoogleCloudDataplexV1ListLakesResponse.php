<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1ListLakesResponse extends \Google\Collection
{
  protected $collection_key = 'unreachableLocations';
  protected $lakesType = GoogleCloudDataplexV1Lake::class;
  protected $lakesDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachableLocations;

  
  public function setLakes($lakes)
  {
    $this->lakes = $lakes;
  }
  
  public function getLakes()
  {
    return $this->lakes;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setUnreachableLocations($unreachableLocations)
  {
    $this->unreachableLocations = $unreachableLocations;
  }
  
  public function getUnreachableLocations()
  {
    return $this->unreachableLocations;
  }
}


class_alias(GoogleCloudDataplexV1ListLakesResponse::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1ListLakesResponse');
