<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1TelemetryEventNotificationFilter extends \Google\Collection
{
  protected $collection_key = 'eventTypes';
  
  public $eventTypes;

  
  public function setEventTypes($eventTypes)
  {
    $this->eventTypes = $eventTypes;
  }
  
  public function getEventTypes()
  {
    return $this->eventTypes;
  }
}


class_alias(GoogleChromeManagementV1TelemetryEventNotificationFilter::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1TelemetryEventNotificationFilter');
