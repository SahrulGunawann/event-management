<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1ListDiscoveredApiObservationsResponse extends \Google\Collection
{
  protected $collection_key = 'discoveredApiObservations';
  protected $discoveredApiObservationsType = GoogleCloudApihubV1DiscoveredApiObservation::class;
  protected $discoveredApiObservationsDataType = 'array';
  
  public $nextPageToken;

  
  public function setDiscoveredApiObservations($discoveredApiObservations)
  {
    $this->discoveredApiObservations = $discoveredApiObservations;
  }
  
  public function getDiscoveredApiObservations()
  {
    return $this->discoveredApiObservations;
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


class_alias(GoogleCloudApihubV1ListDiscoveredApiObservationsResponse::class, 'Google_Service_APIhub_GoogleCloudApihubV1ListDiscoveredApiObservationsResponse');
