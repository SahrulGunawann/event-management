<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1TelemetryEvent extends \Google\Model
{
  
  public const EVENT_TYPE_EVENT_TYPE_UNSPECIFIED = 'EVENT_TYPE_UNSPECIFIED';
  
  public const EVENT_TYPE_AUDIO_SEVERE_UNDERRUN = 'AUDIO_SEVERE_UNDERRUN';
  
  public const EVENT_TYPE_NETWORK_STATE_CHANGE = 'NETWORK_STATE_CHANGE';
  
  public const EVENT_TYPE_USB_ADDED = 'USB_ADDED';
  
  public const EVENT_TYPE_USB_REMOVED = 'USB_REMOVED';
  
  public const EVENT_TYPE_NETWORK_HTTPS_LATENCY_CHANGE = 'NETWORK_HTTPS_LATENCY_CHANGE';
  
  public const EVENT_TYPE_WIFI_SIGNAL_STRENGTH_LOW = 'WIFI_SIGNAL_STRENGTH_LOW';
  
  public const EVENT_TYPE_WIFI_SIGNAL_STRENGTH_RECOVERED = 'WIFI_SIGNAL_STRENGTH_RECOVERED';
  
  public const EVENT_TYPE_VPN_CONNECTION_STATE_CHANGE = 'VPN_CONNECTION_STATE_CHANGE';
  
  public const EVENT_TYPE_APP_INSTALLED = 'APP_INSTALLED';
  
  public const EVENT_TYPE_APP_UNINSTALLED = 'APP_UNINSTALLED';
  
  public const EVENT_TYPE_APP_LAUNCHED = 'APP_LAUNCHED';
  
  public const EVENT_TYPE_OS_CRASH = 'OS_CRASH';
  
  public const EVENT_TYPE_EXTERNAL_DISPLAY_CONNECTED = 'EXTERNAL_DISPLAY_CONNECTED';
  
  public const EVENT_TYPE_EXTERNAL_DISPLAY_DISCONNECTED = 'EXTERNAL_DISPLAY_DISCONNECTED';
  protected $appInstallEventType = GoogleChromeManagementV1TelemetryAppInstallEvent::class;
  protected $appInstallEventDataType = '';
  protected $appLaunchEventType = GoogleChromeManagementV1TelemetryAppLaunchEvent::class;
  protected $appLaunchEventDataType = '';
  protected $appUninstallEventType = GoogleChromeManagementV1TelemetryAppUninstallEvent::class;
  protected $appUninstallEventDataType = '';
  protected $audioSevereUnderrunEventType = GoogleChromeManagementV1TelemetryAudioSevereUnderrunEvent::class;
  protected $audioSevereUnderrunEventDataType = '';
  protected $deviceType = GoogleChromeManagementV1TelemetryDeviceInfo::class;
  protected $deviceDataType = '';
  
  public $eventType;
  protected $externalDisplaysEventType = GoogleChromeManagementV1TelemetryExternalDisplayEvent::class;
  protected $externalDisplaysEventDataType = '';
  protected $httpsLatencyChangeEventType = GoogleChromeManagementV1TelemetryHttpsLatencyChangeEvent::class;
  protected $httpsLatencyChangeEventDataType = '';
  
  public $name;
  protected $networkStateChangeEventType = GoogleChromeManagementV1TelemetryNetworkConnectionStateChangeEvent::class;
  protected $networkStateChangeEventDataType = '';
  protected $osCrashEventType = GoogleChromeManagementV1TelemetryOsCrashEvent::class;
  protected $osCrashEventDataType = '';
  
  public $reportTime;
  protected $usbPeripheralsEventType = GoogleChromeManagementV1TelemetryUsbPeripheralsEvent::class;
  protected $usbPeripheralsEventDataType = '';
  protected $userType = GoogleChromeManagementV1TelemetryUserInfo::class;
  protected $userDataType = '';
  protected $vpnConnectionStateChangeEventType = GoogleChromeManagementV1TelemetryNetworkConnectionStateChangeEvent::class;
  protected $vpnConnectionStateChangeEventDataType = '';
  protected $wifiSignalStrengthEventType = GoogleChromeManagementV1TelemetryNetworkSignalStrengthEvent::class;
  protected $wifiSignalStrengthEventDataType = '';

  
  public function setAppInstallEvent(GoogleChromeManagementV1TelemetryAppInstallEvent $appInstallEvent)
  {
    $this->appInstallEvent = $appInstallEvent;
  }
  
  public function getAppInstallEvent()
  {
    return $this->appInstallEvent;
  }
  
  public function setAppLaunchEvent(GoogleChromeManagementV1TelemetryAppLaunchEvent $appLaunchEvent)
  {
    $this->appLaunchEvent = $appLaunchEvent;
  }
  
  public function getAppLaunchEvent()
  {
    return $this->appLaunchEvent;
  }
  
  public function setAppUninstallEvent(GoogleChromeManagementV1TelemetryAppUninstallEvent $appUninstallEvent)
  {
    $this->appUninstallEvent = $appUninstallEvent;
  }
  
  public function getAppUninstallEvent()
  {
    return $this->appUninstallEvent;
  }
  
  public function setAudioSevereUnderrunEvent(GoogleChromeManagementV1TelemetryAudioSevereUnderrunEvent $audioSevereUnderrunEvent)
  {
    $this->audioSevereUnderrunEvent = $audioSevereUnderrunEvent;
  }
  
  public function getAudioSevereUnderrunEvent()
  {
    return $this->audioSevereUnderrunEvent;
  }
  
  public function setDevice(GoogleChromeManagementV1TelemetryDeviceInfo $device)
  {
    $this->device = $device;
  }
  
  public function getDevice()
  {
    return $this->device;
  }
  
  public function setEventType($eventType)
  {
    $this->eventType = $eventType;
  }
  
  public function getEventType()
  {
    return $this->eventType;
  }
  
  public function setExternalDisplaysEvent(GoogleChromeManagementV1TelemetryExternalDisplayEvent $externalDisplaysEvent)
  {
    $this->externalDisplaysEvent = $externalDisplaysEvent;
  }
  
  public function getExternalDisplaysEvent()
  {
    return $this->externalDisplaysEvent;
  }
  
  public function setHttpsLatencyChangeEvent(GoogleChromeManagementV1TelemetryHttpsLatencyChangeEvent $httpsLatencyChangeEvent)
  {
    $this->httpsLatencyChangeEvent = $httpsLatencyChangeEvent;
  }
  
  public function getHttpsLatencyChangeEvent()
  {
    return $this->httpsLatencyChangeEvent;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNetworkStateChangeEvent(GoogleChromeManagementV1TelemetryNetworkConnectionStateChangeEvent $networkStateChangeEvent)
  {
    $this->networkStateChangeEvent = $networkStateChangeEvent;
  }
  
  public function getNetworkStateChangeEvent()
  {
    return $this->networkStateChangeEvent;
  }
  
  public function setOsCrashEvent(GoogleChromeManagementV1TelemetryOsCrashEvent $osCrashEvent)
  {
    $this->osCrashEvent = $osCrashEvent;
  }
  
  public function getOsCrashEvent()
  {
    return $this->osCrashEvent;
  }
  
  public function setReportTime($reportTime)
  {
    $this->reportTime = $reportTime;
  }
  
  public function getReportTime()
  {
    return $this->reportTime;
  }
  
  public function setUsbPeripheralsEvent(GoogleChromeManagementV1TelemetryUsbPeripheralsEvent $usbPeripheralsEvent)
  {
    $this->usbPeripheralsEvent = $usbPeripheralsEvent;
  }
  
  public function getUsbPeripheralsEvent()
  {
    return $this->usbPeripheralsEvent;
  }
  
  public function setUser(GoogleChromeManagementV1TelemetryUserInfo $user)
  {
    $this->user = $user;
  }
  
  public function getUser()
  {
    return $this->user;
  }
  
  public function setVpnConnectionStateChangeEvent(GoogleChromeManagementV1TelemetryNetworkConnectionStateChangeEvent $vpnConnectionStateChangeEvent)
  {
    $this->vpnConnectionStateChangeEvent = $vpnConnectionStateChangeEvent;
  }
  
  public function getVpnConnectionStateChangeEvent()
  {
    return $this->vpnConnectionStateChangeEvent;
  }
  
  public function setWifiSignalStrengthEvent(GoogleChromeManagementV1TelemetryNetworkSignalStrengthEvent $wifiSignalStrengthEvent)
  {
    $this->wifiSignalStrengthEvent = $wifiSignalStrengthEvent;
  }
  
  public function getWifiSignalStrengthEvent()
  {
    return $this->wifiSignalStrengthEvent;
  }
}


class_alias(GoogleChromeManagementV1TelemetryEvent::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1TelemetryEvent');
