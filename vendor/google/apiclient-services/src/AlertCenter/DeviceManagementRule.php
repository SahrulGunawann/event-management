<?php


namespace Google\Service\AlertCenter;

class DeviceManagementRule extends \Google\Model
{
  
  public $deviceId;
  
  public $deviceModel;
  
  public $deviceType;
  
  public $email;
  
  public $id;
  
  public $iosVendorId;
  
  public $ownerId;
  
  public $resourceId;
  
  public $ruleAction;
  
  public $serialNumber;

  
  public function setDeviceId($deviceId)
  {
    $this->deviceId = $deviceId;
  }
  
  public function getDeviceId()
  {
    return $this->deviceId;
  }
  
  public function setDeviceModel($deviceModel)
  {
    $this->deviceModel = $deviceModel;
  }
  
  public function getDeviceModel()
  {
    return $this->deviceModel;
  }
  
  public function setDeviceType($deviceType)
  {
    $this->deviceType = $deviceType;
  }
  
  public function getDeviceType()
  {
    return $this->deviceType;
  }
  
  public function setEmail($email)
  {
    $this->email = $email;
  }
  
  public function getEmail()
  {
    return $this->email;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setIosVendorId($iosVendorId)
  {
    $this->iosVendorId = $iosVendorId;
  }
  
  public function getIosVendorId()
  {
    return $this->iosVendorId;
  }
  
  public function setOwnerId($ownerId)
  {
    $this->ownerId = $ownerId;
  }
  
  public function getOwnerId()
  {
    return $this->ownerId;
  }
  
  public function setResourceId($resourceId)
  {
    $this->resourceId = $resourceId;
  }
  
  public function getResourceId()
  {
    return $this->resourceId;
  }
  
  public function setRuleAction($ruleAction)
  {
    $this->ruleAction = $ruleAction;
  }
  
  public function getRuleAction()
  {
    return $this->ruleAction;
  }
  
  public function setSerialNumber($serialNumber)
  {
    $this->serialNumber = $serialNumber;
  }
  
  public function getSerialNumber()
  {
    return $this->serialNumber;
  }
}


class_alias(DeviceManagementRule::class, 'Google_Service_AlertCenter_DeviceManagementRule');
