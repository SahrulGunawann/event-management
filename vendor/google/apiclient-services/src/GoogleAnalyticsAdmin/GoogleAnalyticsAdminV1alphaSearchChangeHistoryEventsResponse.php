<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1alphaSearchChangeHistoryEventsResponse extends \Google\Collection
{
  protected $collection_key = 'changeHistoryEvents';
  protected $changeHistoryEventsType = GoogleAnalyticsAdminV1alphaChangeHistoryEvent::class;
  protected $changeHistoryEventsDataType = 'array';
  
  public $nextPageToken;

  
  public function setChangeHistoryEvents($changeHistoryEvents)
  {
    $this->changeHistoryEvents = $changeHistoryEvents;
  }
  
  public function getChangeHistoryEvents()
  {
    return $this->changeHistoryEvents;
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


class_alias(GoogleAnalyticsAdminV1alphaSearchChangeHistoryEventsResponse::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1alphaSearchChangeHistoryEventsResponse');
