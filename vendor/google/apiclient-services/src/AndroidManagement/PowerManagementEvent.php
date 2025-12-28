<?php


namespace Google\Service\AndroidManagement;

class PowerManagementEvent extends \Google\Model
{
  
  public const EVENT_TYPE_POWER_MANAGEMENT_EVENT_TYPE_UNSPECIFIED = 'POWER_MANAGEMENT_EVENT_TYPE_UNSPECIFIED';
  
  public const EVENT_TYPE_BATTERY_LEVEL_COLLECTED = 'BATTERY_LEVEL_COLLECTED';
  
  public const EVENT_TYPE_POWER_CONNECTED = 'POWER_CONNECTED';
  
  public const EVENT_TYPE_POWER_DISCONNECTED = 'POWER_DISCONNECTED';
  
  public const EVENT_TYPE_BATTERY_LOW = 'BATTERY_LOW';
  
  public const EVENT_TYPE_BATTERY_OKAY = 'BATTERY_OKAY';
  
  public const EVENT_TYPE_BOOT_COMPLETED = 'BOOT_COMPLETED';
  
  public const EVENT_TYPE_SHUTDOWN = 'SHUTDOWN';
  
  public $batteryLevel;
  
  public $createTime;
  
  public $eventType;

  
  public function setBatteryLevel($batteryLevel)
  {
    $this->batteryLevel = $batteryLevel;
  }
  
  public function getBatteryLevel()
  {
    return $this->batteryLevel;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setEventType($eventType)
  {
    $this->eventType = $eventType;
  }
  
  public function getEventType()
  {
    return $this->eventType;
  }
}


class_alias(PowerManagementEvent::class, 'Google_Service_AndroidManagement_PowerManagementEvent');
