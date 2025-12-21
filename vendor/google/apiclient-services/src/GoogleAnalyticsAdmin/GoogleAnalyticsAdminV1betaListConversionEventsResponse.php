<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1betaListConversionEventsResponse extends \Google\Collection
{
  protected $collection_key = 'conversionEvents';
  protected $conversionEventsType = GoogleAnalyticsAdminV1betaConversionEvent::class;
  protected $conversionEventsDataType = 'array';
  
  public $nextPageToken;

  
  public function setConversionEvents($conversionEvents)
  {
    $this->conversionEvents = $conversionEvents;
  }
  
  public function getConversionEvents()
  {
    return $this->conversionEvents;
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


class_alias(GoogleAnalyticsAdminV1betaListConversionEventsResponse::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1betaListConversionEventsResponse');
