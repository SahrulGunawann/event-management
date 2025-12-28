<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1betaListKeyEventsResponse extends \Google\Collection
{
  protected $collection_key = 'keyEvents';
  protected $keyEventsType = GoogleAnalyticsAdminV1betaKeyEvent::class;
  protected $keyEventsDataType = 'array';
  
  public $nextPageToken;

  
  public function setKeyEvents($keyEvents)
  {
    $this->keyEvents = $keyEvents;
  }
  
  public function getKeyEvents()
  {
    return $this->keyEvents;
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


class_alias(GoogleAnalyticsAdminV1betaListKeyEventsResponse::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1betaListKeyEventsResponse');
