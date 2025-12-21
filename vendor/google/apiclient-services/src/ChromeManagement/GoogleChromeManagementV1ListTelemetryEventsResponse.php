<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1ListTelemetryEventsResponse extends \Google\Collection
{
  protected $collection_key = 'telemetryEvents';
  
  public $nextPageToken;
  protected $telemetryEventsType = GoogleChromeManagementV1TelemetryEvent::class;
  protected $telemetryEventsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setTelemetryEvents($telemetryEvents)
  {
    $this->telemetryEvents = $telemetryEvents;
  }
  
  public function getTelemetryEvents()
  {
    return $this->telemetryEvents;
  }
}


class_alias(GoogleChromeManagementV1ListTelemetryEventsResponse::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1ListTelemetryEventsResponse');
