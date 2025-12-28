<?php


namespace Google\Service\VMwareEngine;

class Upgrade extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_SCHEDULED = 'SCHEDULED';
  
  public const STATE_ONGOING = 'ONGOING';
  
  public const STATE_SUCCEEDED = 'SUCCEEDED';
  
  public const STATE_PAUSED = 'PAUSED';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_CANCELLING = 'CANCELLING';
  
  public const STATE_CANCELLED = 'CANCELLED';
  
  public const STATE_RESCHEDULING = 'RESCHEDULING';
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_VSPHERE_UPGRADE = 'VSPHERE_UPGRADE';
  
  public const TYPE_VSPHERE_PATCH = 'VSPHERE_PATCH';
  
  public const TYPE_WORKAROUND = 'WORKAROUND';
  
  public const TYPE_FIRMWARE_UPGRADE = 'FIRMWARE_UPGRADE';
  
  public const TYPE_SWITCH_UPGRADE = 'SWITCH_UPGRADE';
  
  public const TYPE_OTHER = 'OTHER';
  
  public const TYPE_INFRASTRUCTURE_UPGRADE = 'INFRASTRUCTURE_UPGRADE';
  protected $collection_key = 'componentUpgrades';
  protected $componentUpgradesType = VmwareUpgradeComponent::class;
  protected $componentUpgradesDataType = 'array';
  
  public $createTime;
  
  public $description;
  
  public $endTime;
  
  public $estimatedDuration;
  
  public $etag;
  
  public $name;
  protected $scheduleType = Schedule::class;
  protected $scheduleDataType = '';
  
  public $startVersion;
  
  public $state;
  
  public $targetVersion;
  
  public $type;
  
  public $uid;
  
  public $updateTime;
  
  public $version;

  
  public function setComponentUpgrades($componentUpgrades)
  {
    $this->componentUpgrades = $componentUpgrades;
  }
  
  public function getComponentUpgrades()
  {
    return $this->componentUpgrades;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setEstimatedDuration($estimatedDuration)
  {
    $this->estimatedDuration = $estimatedDuration;
  }
  
  public function getEstimatedDuration()
  {
    return $this->estimatedDuration;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSchedule(Schedule $schedule)
  {
    $this->schedule = $schedule;
  }
  
  public function getSchedule()
  {
    return $this->schedule;
  }
  
  public function setStartVersion($startVersion)
  {
    $this->startVersion = $startVersion;
  }
  
  public function getStartVersion()
  {
    return $this->startVersion;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setTargetVersion($targetVersion)
  {
    $this->targetVersion = $targetVersion;
  }
  
  public function getTargetVersion()
  {
    return $this->targetVersion;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setUid($uid)
  {
    $this->uid = $uid;
  }
  
  public function getUid()
  {
    return $this->uid;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(Upgrade::class, 'Google_Service_VMwareEngine_Upgrade');
