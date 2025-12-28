<?php


namespace Google\Service\CloudIdentity;

class GoogleAppsCloudidentityDevicesV1CancelWipeDeviceResponse extends \Google\Model
{
  protected $deviceType = GoogleAppsCloudidentityDevicesV1Device::class;
  protected $deviceDataType = '';

  
  public function setDevice(GoogleAppsCloudidentityDevicesV1Device $device)
  {
    $this->device = $device;
  }
  
  public function getDevice()
  {
    return $this->device;
  }
}


class_alias(GoogleAppsCloudidentityDevicesV1CancelWipeDeviceResponse::class, 'Google_Service_CloudIdentity_GoogleAppsCloudidentityDevicesV1CancelWipeDeviceResponse');
