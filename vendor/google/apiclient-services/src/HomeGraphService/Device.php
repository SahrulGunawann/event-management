<?php


namespace Google\Service\HomeGraphService;

class Device extends \Google\Collection
{
  protected $collection_key = 'traits';
  
  public $attributes;
  
  public $customData;
  protected $deviceInfoType = DeviceInfo::class;
  protected $deviceInfoDataType = '';
  
  public $id;
  protected $nameType = DeviceNames::class;
  protected $nameDataType = '';
  
  public $notificationSupportedByAgent;
  protected $otherDeviceIdsType = AgentOtherDeviceId::class;
  protected $otherDeviceIdsDataType = 'array';
  
  public $roomHint;
  
  public $structureHint;
  
  public $traits;
  
  public $type;
  
  public $willReportState;

  
  public function setAttributes($attributes)
  {
    $this->attributes = $attributes;
  }
  
  public function getAttributes()
  {
    return $this->attributes;
  }
  
  public function setCustomData($customData)
  {
    $this->customData = $customData;
  }
  
  public function getCustomData()
  {
    return $this->customData;
  }
  
  public function setDeviceInfo(DeviceInfo $deviceInfo)
  {
    $this->deviceInfo = $deviceInfo;
  }
  
  public function getDeviceInfo()
  {
    return $this->deviceInfo;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setName(DeviceNames $name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNotificationSupportedByAgent($notificationSupportedByAgent)
  {
    $this->notificationSupportedByAgent = $notificationSupportedByAgent;
  }
  
  public function getNotificationSupportedByAgent()
  {
    return $this->notificationSupportedByAgent;
  }
  
  public function setOtherDeviceIds($otherDeviceIds)
  {
    $this->otherDeviceIds = $otherDeviceIds;
  }
  
  public function getOtherDeviceIds()
  {
    return $this->otherDeviceIds;
  }
  
  public function setRoomHint($roomHint)
  {
    $this->roomHint = $roomHint;
  }
  
  public function getRoomHint()
  {
    return $this->roomHint;
  }
  
  public function setStructureHint($structureHint)
  {
    $this->structureHint = $structureHint;
  }
  
  public function getStructureHint()
  {
    return $this->structureHint;
  }
  
  public function setTraits($traits)
  {
    $this->traits = $traits;
  }
  
  public function getTraits()
  {
    return $this->traits;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setWillReportState($willReportState)
  {
    $this->willReportState = $willReportState;
  }
  
  public function getWillReportState()
  {
    return $this->willReportState;
  }
}


class_alias(Device::class, 'Google_Service_HomeGraphService_Device');
