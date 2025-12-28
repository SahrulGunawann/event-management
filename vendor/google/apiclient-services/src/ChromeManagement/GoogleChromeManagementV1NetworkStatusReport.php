<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1NetworkStatusReport extends \Google\Collection
{
  
  public const CONNECTION_STATE_NETWORK_CONNECTION_STATE_UNSPECIFIED = 'NETWORK_CONNECTION_STATE_UNSPECIFIED';
  
  public const CONNECTION_STATE_ONLINE = 'ONLINE';
  
  public const CONNECTION_STATE_CONNECTED = 'CONNECTED';
  
  public const CONNECTION_STATE_PORTAL = 'PORTAL';
  
  public const CONNECTION_STATE_CONNECTING = 'CONNECTING';
  
  public const CONNECTION_STATE_NOT_CONNECTED = 'NOT_CONNECTED';
  
  public const CONNECTION_TYPE_NETWORK_TYPE_UNSPECIFIED = 'NETWORK_TYPE_UNSPECIFIED';
  
  public const CONNECTION_TYPE_CELLULAR = 'CELLULAR';
  
  public const CONNECTION_TYPE_ETHERNET = 'ETHERNET';
  
  public const CONNECTION_TYPE_TETHER = 'TETHER';
  
  public const CONNECTION_TYPE_VPN = 'VPN';
  
  public const CONNECTION_TYPE_WIFI = 'WIFI';
  protected $collection_key = 'ipv6Address';
  
  public $connectionState;
  
  public $connectionType;
  
  public $encryptionOn;
  
  public $gatewayIpAddress;
  
  public $gatewayIpv6Address;
  
  public $guid;
  
  public $ipv6Address;
  
  public $lanIpAddress;
  
  public $linkDownSpeedKbps;
  
  public $metered;
  
  public $receivingBitRateMbps;
  
  public $reportTime;
  
  public $sampleFrequency;
  
  public $signalStrengthDbm;
  
  public $transmissionBitRateMbps;
  
  public $transmissionPowerDbm;
  
  public $wifiLinkQuality;
  
  public $wifiPowerManagementEnabled;

  
  public function setConnectionState($connectionState)
  {
    $this->connectionState = $connectionState;
  }
  
  public function getConnectionState()
  {
    return $this->connectionState;
  }
  
  public function setConnectionType($connectionType)
  {
    $this->connectionType = $connectionType;
  }
  
  public function getConnectionType()
  {
    return $this->connectionType;
  }
  
  public function setEncryptionOn($encryptionOn)
  {
    $this->encryptionOn = $encryptionOn;
  }
  
  public function getEncryptionOn()
  {
    return $this->encryptionOn;
  }
  
  public function setGatewayIpAddress($gatewayIpAddress)
  {
    $this->gatewayIpAddress = $gatewayIpAddress;
  }
  
  public function getGatewayIpAddress()
  {
    return $this->gatewayIpAddress;
  }
  
  public function setGatewayIpv6Address($gatewayIpv6Address)
  {
    $this->gatewayIpv6Address = $gatewayIpv6Address;
  }
  
  public function getGatewayIpv6Address()
  {
    return $this->gatewayIpv6Address;
  }
  
  public function setGuid($guid)
  {
    $this->guid = $guid;
  }
  
  public function getGuid()
  {
    return $this->guid;
  }
  
  public function setIpv6Address($ipv6Address)
  {
    $this->ipv6Address = $ipv6Address;
  }
  
  public function getIpv6Address()
  {
    return $this->ipv6Address;
  }
  
  public function setLanIpAddress($lanIpAddress)
  {
    $this->lanIpAddress = $lanIpAddress;
  }
  
  public function getLanIpAddress()
  {
    return $this->lanIpAddress;
  }
  
  public function setLinkDownSpeedKbps($linkDownSpeedKbps)
  {
    $this->linkDownSpeedKbps = $linkDownSpeedKbps;
  }
  
  public function getLinkDownSpeedKbps()
  {
    return $this->linkDownSpeedKbps;
  }
  
  public function setMetered($metered)
  {
    $this->metered = $metered;
  }
  
  public function getMetered()
  {
    return $this->metered;
  }
  
  public function setReceivingBitRateMbps($receivingBitRateMbps)
  {
    $this->receivingBitRateMbps = $receivingBitRateMbps;
  }
  
  public function getReceivingBitRateMbps()
  {
    return $this->receivingBitRateMbps;
  }
  
  public function setReportTime($reportTime)
  {
    $this->reportTime = $reportTime;
  }
  
  public function getReportTime()
  {
    return $this->reportTime;
  }
  
  public function setSampleFrequency($sampleFrequency)
  {
    $this->sampleFrequency = $sampleFrequency;
  }
  
  public function getSampleFrequency()
  {
    return $this->sampleFrequency;
  }
  
  public function setSignalStrengthDbm($signalStrengthDbm)
  {
    $this->signalStrengthDbm = $signalStrengthDbm;
  }
  
  public function getSignalStrengthDbm()
  {
    return $this->signalStrengthDbm;
  }
  
  public function setTransmissionBitRateMbps($transmissionBitRateMbps)
  {
    $this->transmissionBitRateMbps = $transmissionBitRateMbps;
  }
  
  public function getTransmissionBitRateMbps()
  {
    return $this->transmissionBitRateMbps;
  }
  
  public function setTransmissionPowerDbm($transmissionPowerDbm)
  {
    $this->transmissionPowerDbm = $transmissionPowerDbm;
  }
  
  public function getTransmissionPowerDbm()
  {
    return $this->transmissionPowerDbm;
  }
  
  public function setWifiLinkQuality($wifiLinkQuality)
  {
    $this->wifiLinkQuality = $wifiLinkQuality;
  }
  
  public function getWifiLinkQuality()
  {
    return $this->wifiLinkQuality;
  }
  
  public function setWifiPowerManagementEnabled($wifiPowerManagementEnabled)
  {
    $this->wifiPowerManagementEnabled = $wifiPowerManagementEnabled;
  }
  
  public function getWifiPowerManagementEnabled()
  {
    return $this->wifiPowerManagementEnabled;
  }
}


class_alias(GoogleChromeManagementV1NetworkStatusReport::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1NetworkStatusReport');
