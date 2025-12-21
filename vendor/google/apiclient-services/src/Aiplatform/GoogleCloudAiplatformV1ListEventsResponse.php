<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ListEventsResponse extends \Google\Collection
{
  protected $collection_key = 'sessionEvents';
  
  public $nextPageToken;
  protected $sessionEventsType = GoogleCloudAiplatformV1SessionEvent::class;
  protected $sessionEventsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setSessionEvents($sessionEvents)
  {
    $this->sessionEvents = $sessionEvents;
  }
  
  public function getSessionEvents()
  {
    return $this->sessionEvents;
  }
}


class_alias(GoogleCloudAiplatformV1ListEventsResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ListEventsResponse');
