<?php


namespace Google\Service\Datalineage;

class GoogleCloudDatacatalogLineageV1ListRunsResponse extends \Google\Collection
{
  protected $collection_key = 'runs';
  
  public $nextPageToken;
  protected $runsType = GoogleCloudDatacatalogLineageV1Run::class;
  protected $runsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setRuns($runs)
  {
    $this->runs = $runs;
  }
  
  public function getRuns()
  {
    return $this->runs;
  }
}


class_alias(GoogleCloudDatacatalogLineageV1ListRunsResponse::class, 'Google_Service_Datalineage_GoogleCloudDatacatalogLineageV1ListRunsResponse');
