<?php


namespace Google\Service\AndroidEnterprise;

class NewDeviceEvent extends \Google\Model
{
  public const MANAGEMENT_TYPE_managedDevice = 'managedDevice';
  public const MANAGEMENT_TYPE_managedProfile = 'managedProfile';
  
  public $deviceId;
  
  public $dpcPackageName;
  
  public $managementType;
  
  public $userId;

  
  public function setDeviceId($deviceId)
  {
    $this->deviceId = $deviceId;
  }
  
  public function getDeviceId()
  {
    return $this->deviceId;
  }
  
  public function setDpcPackageName($dpcPackageName)
  {
    $this->dpcPackageName = $dpcPackageName;
  }
  
  public function getDpcPackageName()
  {
    return $this->dpcPackageName;
  }
  
  public function setManagementType($managementType)
  {
    $this->managementType = $managementType;
  }
  
  public function getManagementType()
  {
    return $this->managementType;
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


class_alias(NewDeviceEvent::class, 'Google_Service_AndroidEnterprise_NewDeviceEvent');
