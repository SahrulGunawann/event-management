<?php


namespace Google\Service\HomeGraphService;

class StateAndNotificationPayload extends \Google\Model
{
  protected $devicesType = ReportStateAndNotificationDevice::class;
  protected $devicesDataType = '';

  
  public function setDevices(ReportStateAndNotificationDevice $devices)
  {
    $this->devices = $devices;
  }
  
  public function getDevices()
  {
    return $this->devices;
  }
}


class_alias(StateAndNotificationPayload::class, 'Google_Service_HomeGraphService_StateAndNotificationPayload');
