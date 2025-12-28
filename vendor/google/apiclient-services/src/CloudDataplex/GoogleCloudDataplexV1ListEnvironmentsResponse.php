<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1ListEnvironmentsResponse extends \Google\Collection
{
  protected $collection_key = 'environments';
  protected $environmentsType = GoogleCloudDataplexV1Environment::class;
  protected $environmentsDataType = 'array';
  
  public $nextPageToken;

  
  public function setEnvironments($environments)
  {
    $this->environments = $environments;
  }
  
  public function getEnvironments()
  {
    return $this->environments;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(GoogleCloudDataplexV1ListEnvironmentsResponse::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1ListEnvironmentsResponse');
