<?php


namespace Google\Service\Testing;

class ListDeviceSessionsResponse extends \Google\Collection
{
  protected $collection_key = 'deviceSessions';
  protected $deviceSessionsType = DeviceSession::class;
  protected $deviceSessionsDataType = 'array';
  
  public $nextPageToken;

  
  public function setDeviceSessions($deviceSessions)
  {
    $this->deviceSessions = $deviceSessions;
  }
  
  public function getDeviceSessions()
  {
    return $this->deviceSessions;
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


class_alias(ListDeviceSessionsResponse::class, 'Google_Service_Testing_ListDeviceSessionsResponse');
