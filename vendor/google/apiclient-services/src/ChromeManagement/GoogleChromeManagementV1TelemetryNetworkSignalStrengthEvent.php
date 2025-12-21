<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1TelemetryNetworkSignalStrengthEvent extends \Google\Model
{
  
  public $guid;
  
  public $signalStrengthDbm;

  
  public function setGuid($guid)
  {
    $this->guid = $guid;
  }
  
  public function getGuid()
  {
    return $this->guid;
  }
  
  public function setSignalStrengthDbm($signalStrengthDbm)
  {
    $this->signalStrengthDbm = $signalStrengthDbm;
  }
  
  public function getSignalStrengthDbm()
  {
    return $this->signalStrengthDbm;
  }
}


class_alias(GoogleChromeManagementV1TelemetryNetworkSignalStrengthEvent::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1TelemetryNetworkSignalStrengthEvent');
