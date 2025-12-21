<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1TelemetryUser extends \Google\Collection
{
  protected $collection_key = 'userDevice';
  
  public $customer;
  
  public $name;
  
  public $orgUnitId;
  protected $userDeviceType = GoogleChromeManagementV1TelemetryUserDevice::class;
  protected $userDeviceDataType = 'array';
  
  public $userEmail;
  
  public $userId;

  
  public function setCustomer($customer)
  {
    $this->customer = $customer;
  }
  
  public function getCustomer()
  {
    return $this->customer;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOrgUnitId($orgUnitId)
  {
    $this->orgUnitId = $orgUnitId;
  }
  
  public function getOrgUnitId()
  {
    return $this->orgUnitId;
  }
  
  public function setUserDevice($userDevice)
  {
    $this->userDevice = $userDevice;
  }
  
  public function getUserDevice()
  {
    return $this->userDevice;
  }
  
  public function setUserEmail($userEmail)
  {
    $this->userEmail = $userEmail;
  }
  
  public function getUserEmail()
  {
    return $this->userEmail;
  }
  
  public function setUserId($userId)
  {
    $this->userId = $userId;
  }
  
  public function getUserId()
  {
    return $this->userId;
  }
}


class_alias(GoogleChromeManagementV1TelemetryUser::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1TelemetryUser');
