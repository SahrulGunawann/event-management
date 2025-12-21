<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1ListTelemetryNotificationConfigsResponse extends \Google\Collection
{
  protected $collection_key = 'telemetryNotificationConfigs';
  
  public $nextPageToken;
  protected $telemetryNotificationConfigsType = GoogleChromeManagementV1TelemetryNotificationConfig::class;
  protected $telemetryNotificationConfigsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setTelemetryNotificationConfigs($telemetryNotificationConfigs)
  {
    $this->telemetryNotificationConfigs = $telemetryNotificationConfigs;
  }
  
  public function getTelemetryNotificationConfigs()
  {
    return $this->telemetryNotificationConfigs;
  }
}


class_alias(GoogleChromeManagementV1ListTelemetryNotificationConfigsResponse::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1ListTelemetryNotificationConfigsResponse');
