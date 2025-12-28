<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1ListDiscoveredApiOperationsResponse extends \Google\Collection
{
  protected $collection_key = 'discoveredApiOperations';
  protected $discoveredApiOperationsType = GoogleCloudApihubV1DiscoveredApiOperation::class;
  protected $discoveredApiOperationsDataType = 'array';
  
  public $nextPageToken;

  
  public function setDiscoveredApiOperations($discoveredApiOperations)
  {
    $this->discoveredApiOperations = $discoveredApiOperations;
  }
  
  public function getDiscoveredApiOperations()
  {
    return $this->discoveredApiOperations;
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


class_alias(GoogleCloudApihubV1ListDiscoveredApiOperationsResponse::class, 'Google_Service_APIhub_GoogleCloudApihubV1ListDiscoveredApiOperationsResponse');
