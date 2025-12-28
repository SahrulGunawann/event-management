<?php


namespace Google\Service\Datalineage;

class GoogleCloudDatacatalogLineageV1ListLineageEventsResponse extends \Google\Collection
{
  protected $collection_key = 'lineageEvents';
  protected $lineageEventsType = GoogleCloudDatacatalogLineageV1LineageEvent::class;
  protected $lineageEventsDataType = 'array';
  
  public $nextPageToken;

  
  public function setLineageEvents($lineageEvents)
  {
    $this->lineageEvents = $lineageEvents;
  }
  
  public function getLineageEvents()
  {
    return $this->lineageEvents;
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


class_alias(GoogleCloudDatacatalogLineageV1ListLineageEventsResponse::class, 'Google_Service_Datalineage_GoogleCloudDatacatalogLineageV1ListLineageEventsResponse');
