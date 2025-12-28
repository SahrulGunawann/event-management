<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1alphaListConversionEventsResponse extends \Google\Collection
{
  protected $collection_key = 'conversionEvents';
  protected $conversionEventsType = GoogleAnalyticsAdminV1alphaConversionEvent::class;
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


class_alias(GoogleAnalyticsAdminV1alphaListConversionEventsResponse::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1alphaListConversionEventsResponse');
