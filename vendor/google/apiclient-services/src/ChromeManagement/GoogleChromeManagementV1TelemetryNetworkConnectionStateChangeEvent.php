<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1TelemetryNetworkConnectionStateChangeEvent extends \Google\Model
{
  
  public const CONNECTION_STATE_NETWORK_CONNECTION_STATE_UNSPECIFIED = 'NETWORK_CONNECTION_STATE_UNSPECIFIED';
  
  public const CONNECTION_STATE_ONLINE = 'ONLINE';
  
  public const CONNECTION_STATE_CONNECTED = 'CONNECTED';
  
  public const CONNECTION_STATE_PORTAL = 'PORTAL';
  
  public const CONNECTION_STATE_CONNECTING = 'CONNECTING';
  
  public const CONNECTION_STATE_NOT_CONNECTED = 'NOT_CONNECTED';
  
  public $connectionState;
  
  public $guid;

  
  public function setConnectionState($connectionState)
  {
    $this->connectionState = $connectionState;
  }
  
  public function getConnectionState()
  {
    return $this->connectionState;
  }
  
  public function setGuid($guid)
  {
    $this->guid = $guid;
  }
  
  public function getGuid()
  {
    return $this->guid;
  }
}


class_alias(GoogleChromeManagementV1TelemetryNetworkConnectionStateChangeEvent::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1TelemetryNetworkConnectionStateChangeEvent');
