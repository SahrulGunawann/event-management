<?php


namespace Google\Service\CloudIdentity;

class GoogleAppsCloudidentityDevicesV1BlockDeviceUserResponse extends \Google\Model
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


class_alias(GoogleAppsCloudidentityDevicesV1BlockDeviceUserResponse::class, 'Google_Service_CloudIdentity_GoogleAppsCloudidentityDevicesV1BlockDeviceUserResponse');
