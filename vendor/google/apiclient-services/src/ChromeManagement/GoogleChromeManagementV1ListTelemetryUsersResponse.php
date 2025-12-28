<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1ListTelemetryUsersResponse extends \Google\Collection
{
  protected $collection_key = 'telemetryUsers';
  
  public $nextPageToken;
  protected $telemetryUsersType = GoogleChromeManagementV1TelemetryUser::class;
  protected $telemetryUsersDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setTelemetryUsers($telemetryUsers)
  {
    $this->telemetryUsers = $telemetryUsers;
  }
  
  public function getTelemetryUsers()
  {
    return $this->telemetryUsers;
  }
}


class_alias(GoogleChromeManagementV1ListTelemetryUsersResponse::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1ListTelemetryUsersResponse');
