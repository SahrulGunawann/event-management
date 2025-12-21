<?php


namespace Google\Service\CloudIdentity;

class GoogleAppsCloudidentityDevicesV1ListDeviceUsersResponse extends \Google\Collection
{
  protected $collection_key = 'deviceUsers';
  protected $deviceUsersType = GoogleAppsCloudidentityDevicesV1DeviceUser::class;
  protected $deviceUsersDataType = 'array';
  
  public $nextPageToken;

  
  public function setDeviceUsers($deviceUsers)
  {
    $this->deviceUsers = $deviceUsers;
  }
  
  public function getDeviceUsers()
  {
    return $this->deviceUsers;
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


class_alias(GoogleAppsCloudidentityDevicesV1ListDeviceUsersResponse::class, 'Google_Service_CloudIdentity_GoogleAppsCloudidentityDevicesV1ListDeviceUsersResponse');
