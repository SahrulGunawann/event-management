<?php


namespace Google\Service\CloudIdentity;

class GoogleAppsCloudidentityDevicesV1CancelWipeDeviceUserResponse extends \Google\Model
{
  protected $deviceUserType = GoogleAppsCloudidentityDevicesV1DeviceUser::class;
  protected $deviceUserDataType = '';

  
  public function setDeviceUser(GoogleAppsCloudidentityDevicesV1DeviceUser $deviceUser)
  {
    $this->deviceUser = $deviceUser;
  }
  
  public function getDeviceUser()
  {
    return $this->deviceUser;
  }
}


class_alias(GoogleAppsCloudidentityDevicesV1CancelWipeDeviceUserResponse::class, 'Google_Service_CloudIdentity_GoogleAppsCloudidentityDevicesV1CancelWipeDeviceUserResponse');
